<?php

namespace App\Services;

use App\Models\Guest;
use App\Models\Invitation;
use App\Support\PhoneNumber;
use DateTimeInterface;
use Illuminate\Support\Str;
use OpenSpout\Reader\CSV\Options as CsvOptions;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use Throwable;

class GuestService
{
    /**
     * @param  array{name: string, phone?: string|null, group_name?: string|null, notes?: string|null}  $data
     */
    public function create(Invitation $invitation, array $data): Guest
    {
        $guest = $invitation->guests()->make([
            'name' => trim($data['name']),
            'phone' => PhoneNumber::normalize($data['phone'] ?? null),
            'group_name' => filled($data['group_name'] ?? null) ? trim($data['group_name']) : null,
            'notes' => filled($data['notes'] ?? null) ? trim($data['notes']) : null,
        ]);

        $guest->forceFill(['token' => $this->newToken()])->save();

        return $guest->refresh();
    }

    /**
     * @param  array{name: string, phone?: string|null, group_name?: string|null, notes?: string|null}  $data
     */
    public function update(Guest $guest, array $data): Guest
    {
        $guest->fill([
            'name' => trim($data['name']),
            'phone' => PhoneNumber::normalize($data['phone'] ?? null),
            'group_name' => filled($data['group_name'] ?? null) ? trim($data['group_name']) : null,
            'notes' => filled($data['notes'] ?? null) ? trim($data['notes']) : null,
        ]);

        $guest->save();

        return $guest->refresh();
    }

    public function delete(Guest $guest): void
    {
        $guest->delete();
    }

    public function markWhatsappSent(Guest $guest): void
    {
        $guest->forceFill(['wa_sent_at' => now()])->save();
    }

    public function personalUrl(Invitation $invitation, Guest $guest): string
    {
        return route('invitations.public', [
            'slug' => $invitation->slug,
            'g' => $guest->token,
        ]);
    }

    public function whatsappUrl(Invitation $invitation, Guest $guest): ?string
    {
        if ($guest->phone === null || ! PhoneNumber::isValid($guest->phone)) {
            return null;
        }

        $couple = $invitation->coupleLabel();
        $message = "Assalamualaikum warahmatullahi wabarakatuh\n\n"
            ."Yth. {$guest->name},\n"
            ."Tanpa mengurangi rasa hormat, kami mengundang Anda untuk hadir di pernikahan {$couple}.\n\n"
            .'Buka undangan: '.$this->personalUrl($invitation, $guest)."\n\n"
            ."Merupakan suatu kehormatan bagi kami bila Anda berkenan hadir.\n\n"
            .'Terima kasih.';

        return 'https://wa.me/'.$guest->phone.'?text='.rawurlencode($message);
    }

    /**
     * Parse a CSV or XLSX file and create guests for the invitation.
     *
     * @return array{imported: int, skipped: int, errors: list<string>}
     */
    public function import(Invitation $invitation, string $path, string $extension): array
    {
        $rows = $this->readRows($path, strtolower($extension));
        $header = null;
        $columnMap = [];
        $imported = 0;
        $skipped = 0;
        $errors = [];
        $seenPhones = $invitation->guests()->pluck('phone')->filter()->flip()->all();

        foreach ($rows as $index => $cells) {
            if ($header === null) {
                $header = $this->mapHeader($cells);

                if ($header === null) {
                    return [
                        'imported' => 0,
                        'skipped' => 0,
                        'errors' => ['Baris pertama harus berisi kolom nama (name/nama).'],
                    ];
                }

                $columnMap = $header;

                continue;
            }

            $rowNumber = $index + 1;
            $value = function (string $key) use ($cells, $columnMap): string {
                $position = $columnMap[$key] ?? null;

                return $position === null ? '' : $this->cellToString($cells[$position] ?? null);
            };

            $name = trim($value('name'));
            $rawPhone = trim($value('phone'));
            $groupName = trim($value('group_name'));
            $notes = trim($value('notes'));

            if ($name === '' && $rawPhone === '' && $groupName === '' && $notes === '') {
                continue;
            }

            if ($name === '') {
                $skipped++;
                $errors[] = "Baris {$rowNumber}: nama kosong.";

                continue;
            }

            if (array_key_exists('phone', $columnMap) && $rawPhone !== '') {
                $phone = PhoneNumber::normalize($rawPhone);

                if ($phone === null || ! PhoneNumber::isValid($phone)) {
                    $skipped++;
                    $errors[] = "Baris {$rowNumber}: nomor telepon tidak valid ({$rawPhone}).";

                    continue;
                }

                if (isset($seenPhones[$phone])) {
                    $skipped++;
                    $errors[] = "Baris {$rowNumber}: nomor {$phone} sudah terdaftar.";

                    continue;
                }

                $seenPhones[$phone] = true;
            } elseif ($rawPhone !== '') {
                $phone = null;
            } else {
                $phone = null;
            }

            $this->create($invitation, [
                'name' => Str::limit($name, 150, ''),
                'phone' => $phone,
                'group_name' => $groupName !== '' ? Str::limit($groupName, 100, '') : null,
                'notes' => $notes !== '' ? Str::limit($notes, 1000, '') : null,
            ]);

            $imported++;
        }

        return [
            'imported' => $imported,
            'skipped' => $skipped,
            'errors' => array_slice($errors, 0, 20),
        ];
    }

    public function sampleCsv(): string
    {
        $lines = [
            ['name', 'phone', 'group_name', 'notes'],
            ['Budi Santoso', '081234567890', 'Teman', 'Teman kuliah'],
            ['Siti Aminah', '6281298765432', 'Keluarga', ''],
        ];

        $stream = fopen('php://temp', 'r+');

        if ($stream === false) {
            return '';
        }

        foreach ($lines as $line) {
            fputcsv($stream, $line, escape: '');
        }

        rewind($stream);
        $content = (string) stream_get_contents($stream);
        fclose($stream);

        return $content;
    }

    /**
     * @param  list<mixed>  $cells
     * @return array<string, int>|null
     */
    private function mapHeader(array $cells): ?array
    {
        $aliases = [
            'name' => ['name', 'nama', 'nama tamu', 'nama undangan'],
            'phone' => ['phone', 'telepon', 'telp', 'no hp', 'nomor hp', 'whatsapp', 'wa', 'no whatsapp'],
            'group_name' => ['group', 'group_name', 'grup', 'kelompok', 'kategori'],
            'notes' => ['notes', 'catatan', 'keterangan', 'note'],
        ];

        $map = [];

        foreach ($cells as $position => $cell) {
            $label = strtolower(trim($this->cellToString($cell)));

            if ($label === '') {
                continue;
            }

            foreach ($aliases as $key => $candidates) {
                if (in_array($label, $candidates, true) && ! isset($map[$key])) {
                    $map[$key] = $position;
                }
            }
        }

        return isset($map['name']) ? $map : null;
    }

    /**
     * @return list<list<mixed>>
     */
    private function readRows(string $path, string $extension): array
    {
        $rows = [];

        try {
            if ($extension === 'xlsx') {
                $reader = new XlsxReader;
            } else {
                $delimiter = $this->detectDelimiter($path);
                $reader = new CsvReader(new CsvOptions(FIELD_DELIMITER: $delimiter));
            }

            $reader->open($path);

            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $row) {
                    $rows[] = $row->toArray();

                    if (count($rows) >= 2001) {
                        break 2;
                    }
                }

                break;
            }

            $reader->close();
        } catch (Throwable) {
            return [];
        }

        return $rows;
    }

    private function detectDelimiter(string $path): string
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return ',';
        }

        $firstLine = (string) fgets($handle);
        fclose($handle);

        return substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
    }

    private function cellToString(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        if (is_float($value) && floor($value) === $value) {
            return number_format($value, 0, '', '');
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        return trim((string) $value);
    }

    private function newToken(): string
    {
        do {
            $token = Str::random(40);
        } while (Guest::withTrashed()->where('token', $token)->exists());

        return $token;
    }
}

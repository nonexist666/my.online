<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Services\RecapService;
use Dompdf\Dompdf;
use Dompdf\Options as DompdfOptions;
use Illuminate\Http\Response;
use Illuminate\View\View;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

class RecapController extends Controller
{
    public function __construct(private readonly RecapService $recapService) {}

    public function index(Invitation $invitation): View
    {
        $this->authorize('viewRecap', $invitation);

        return view('invitations.recap', $this->recapService->build($invitation));
    }

    public function exportXlsx(Invitation $invitation): Response
    {
        $this->authorize('viewRecap', $invitation);

        $data = $this->recapService->build($invitation);
        $stream = fopen('php://temp', 'r+');

        if ($stream === false) {
            abort(500, 'Tidak dapat membuat berkas ekspor.');
        }

        $writer = new XlsxWriter;
        $writer->openToStream($stream);

        $writer->getCurrentSheet()->setName('Ringkasan');
        $this->writeRows($writer, [
            ['Rekap Undangan', $invitation->coupleLabel()],
            ['Slug', $invitation->slug],
            ['Diekspor', now()->format('d-m-Y H:i')],
            [],
            ['Kehadiran', 'Jumlah'],
            ['Hadir (tamu)', $data['summary']['attending']],
            ['Hadir (jiwa)', $data['summary']['attending_guests']],
            ['Tidak Hadir', $data['summary']['not_attending']],
            ['Ragu', $data['summary']['maybe']],
            ['Ragu (jiwa)', $data['summary']['maybe_guests']],
            ['Total RSVP', $data['summary']['total_rsvps']],
            ['Total jiwa (hadir + ragu)', $data['summary']['total_guests']],
            ['RSVP tamu umum', $data['summary']['general_rsvps']],
            ['Total ucapan', $data['summary']['wishes_total']],
            ['Ucapan tampil', $data['summary']['wishes_visible']],
            ['Ucapan menunggu', $data['summary']['wishes_pending']],
            ['Ucapan disembunyikan', $data['summary']['wishes_hidden']],
            ['Total kunjungan', $data['summary']['visitor_count']],
        ]);

        $writer->addNewSheetAndMakeItCurrent()->setName('RSVP');
        $rsvpRows = [['No', 'Nama', 'Asal', 'Kehadiran', 'Jumlah Orang', 'Telepon', 'Waktu']];

        foreach ($data['rsvps'] as $index => $rsvp) {
            $rsvpRows[] = [
                $index + 1,
                $rsvp->name,
                $rsvp->originLabel(),
                $rsvp->attendance->label(),
                $rsvp->guest_count,
                $rsvp->phone,
                $rsvp->created_at?->format('d-m-Y H:i'),
            ];
        }

        $this->writeRows($writer, $rsvpRows);

        $writer->addNewSheetAndMakeItCurrent()->setName('Ucapan');
        $wishRows = [['No', 'Nama', 'Asal', 'Ucapan', 'Status', 'Waktu']];

        foreach ($data['wishes'] as $index => $wish) {
            $wishRows[] = [
                $index + 1,
                $wish->name,
                $wish->originLabel(),
                $wish->message,
                $wish->status->label(),
                $wish->created_at?->format('d-m-Y H:i'),
            ];
        }

        $this->writeRows($writer, $wishRows);

        $writer->close();

        rewind($stream);
        $content = (string) stream_get_contents($stream);
        fclose($stream);

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="rekap-'.$invitation->slug.'.xlsx"',
        ]);
    }

    public function exportPdf(Invitation $invitation): Response
    {
        $this->authorize('viewRecap', $invitation);

        $data = $this->recapService->build($invitation);

        $options = new DompdfOptions;
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('invitations.recap-pdf', $data)->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response((string) $dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="rekap-'.$invitation->slug.'.pdf"',
        ]);
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function writeRows(XlsxWriter $writer, array $rows): void
    {
        foreach ($rows as $cells) {
            $writer->addRow(Row::fromValues($cells, detectFormulas: false));
        }
    }
}

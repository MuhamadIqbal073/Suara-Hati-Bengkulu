<?php

namespace App\Services;

use App\Models\Ticket;
use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;

class TicketPdfService
{
    public function render(Ticket $ticket): string
    {
        $ticket->loadMissing(['order.ticketType.event', 'order.payment']);

        $qr = new QrCode(
            data: $ticket->qr_token,
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
        );

        $qrDataUri = (new SvgWriter())->write($qr)->getDataUri();
        $html = view('tickets.pdf', compact('ticket', 'qrDataUri'))->render();

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}

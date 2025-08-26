<?php

declare(strict_types=1);

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\QrCode as QrCodeQrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\ErrorCorrectionLevel;

require_once __DIR__ . '/vendor/autoload.php';

header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

function json_bad_request(string $msg, array $extra = []): void
{
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => $msg] + $extra);
    exit;
}

function hexToRgb(string $hex): array
{
    $hex = ltrim(trim($hex), '#');
    if (!preg_match('/^([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $hex)) return [0, 0, 0];
    if (strlen($hex) === 3) $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
}

try {
    $urlTo = $_POST['urlTo'] ?? '';
    if (!filter_var($urlTo, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $urlTo)) {
        json_bad_request('URL inválida. Debe empezar por http(s)://');
    }

    $fgHex = $_POST['hs-color-input-1'] ?? '#000000';
    $bgHex = $_POST['hs-color-input-2'] ?? '#FFFFFF';
    [$fr, $fg, $fb] = hexToRgb($fgHex);
    [$br, $bg, $bb] = hexToRgb($bgHex);

    $tmpDir = __DIR__ . DIRECTORY_SEPARATOR . 'tmp';
    if (!is_dir($tmpDir) && !mkdir($tmpDir, 0775, true) && !is_dir($tmpDir)) {
        json_bad_request('No se pudo crear el directorio temporal.');
    }
    if (!is_writable($tmpDir)) json_bad_request('La carpeta temporal no es escribible.');

    $logoPath = null;
    if (!empty($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) json_bad_request('Error al subir la imagen.', ['code' => $file['error']]);
        if ($file['size'] > 2 * 1024 * 1024) json_bad_request('La imagen supera 2MB.');

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, ['image/png', 'image/jpeg', 'image/webp'], true)) {
            json_bad_request('Formato de imagen no permitido. Usa PNG/JPG/WEBP.');
        }

        $ext = $mime === 'image/png' ? 'png' : ($mime === 'image/webp' ? 'webp' : 'jpg');
        $logoPath = $tmpDir . DIRECTORY_SEPARATOR . 'logo_' . uniqid('', true) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $logoPath)) {
            json_bad_request('No se pudo guardar la imagen en el servidor.');
        }
    }

    $writer = new PngWriter();

    $qrCode = QrCodeQrCode::create($urlTo)
        ->setSize(480)
        ->setMargin(12)
        ->setForegroundColor(new Color($fr, $fg, $fb))
        ->setBackgroundColor(new Color($br, $bg, $bb))
        ->setErrorCorrectionLevel(ErrorCorrectionLevel::High); // enum (v5.1), sin paréntesis

    $logo = $logoPath ? Logo::create($logoPath)->setResizeToWidth(96) : null;
    $result = $writer->write($qrCode, $logo);

    $outPath = $tmpDir . DIRECTORY_SEPARATOR . 'qr_' . uniqid('', true) . '.png';
    file_put_contents($outPath, $result->getString());

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'dataUri' => $result->getDataUri(), 'path' => basename($outPath)]);
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => 'Error interno', 'detail' => $e->getMessage()]);
}

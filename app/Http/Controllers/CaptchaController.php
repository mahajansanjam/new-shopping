<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CaptchaController extends Controller
{
    public function generate(Request $request)
    {
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $captchaCode = '';
        for ($i = 0; $i < 5; $i++) {
            $captchaCode .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $request->session()->put('captcha_code', $captchaCode);

        $width = 140;
        $height = 42;

        if (function_exists('imagecreatetruecolor')) {
            $image = imagecreatetruecolor($width, $height);
            $bgColor = imagecolorallocate($image, 244, 247, 251);
            imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

            for ($i = 0; $i < 4; $i++) {
                $lineColor = imagecolorallocate($image, random_int(180, 220), random_int(190, 230), random_int(200, 240));
                imageline($image, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $lineColor);
            }

            for ($i = 0; $i < 60; $i++) {
                $dotColor = imagecolorallocate($image, random_int(150, 200), random_int(160, 210), random_int(180, 220));
                imagesetpixel($image, random_int(0, $width), random_int(0, $height), $dotColor);
            }

            $x = 18;
            for ($i = 0; $i < strlen($captchaCode); $i++) {
                $textColor = imagecolorallocate($image, random_int(20, 70), random_int(40, 100), random_int(120, 200));
                $y = random_int(10, 16);
                imagechar($image, 5, $x, $y, $captchaCode[$i], $textColor);
                $x += 22;
            }

            ob_start();
            imagepng($image);
            $pngData = ob_get_clean();
            if (PHP_VERSION_ID < 80000) {
                imagedestroy($image);
            }

            return response($pngData, 200, [
                'Content-Type' => 'image/png',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
        }

        return response($this->buildSvgCaptcha($captchaCode, $width, $height), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Render a captcha as SVG when the PHP GD extension is not enabled.
     */
    private function buildSvgCaptcha(string $code, int $width, int $height): string
    {
        $lines = '';
        for ($i = 0; $i < 4; $i++) {
            $x1 = random_int(0, $width);
            $y1 = random_int(0, $height);
            $x2 = random_int(0, $width);
            $y2 = random_int(0, $height);
            $color = sprintf('rgb(%d,%d,%d)', random_int(180, 220), random_int(190, 230), random_int(200, 240));
            $lines .= "<line x1=\"{$x1}\" y1=\"{$y1}\" x2=\"{$x2}\" y2=\"{$y2}\" stroke=\"{$color}\" stroke-width=\"1.2\"/>";
        }

        $dots = '';
        for ($i = 0; $i < 35; $i++) {
            $cx = random_int(2, $width - 2);
            $cy = random_int(2, $height - 2);
            $color = sprintf('rgb(%d,%d,%d)', random_int(150, 200), random_int(160, 210), random_int(180, 220));
            $dots .= "<circle cx=\"{$cx}\" cy=\"{$cy}\" r=\"1\" fill=\"{$color}\"/>";
        }

        $chars = '';
        $x = 18;
        $length = strlen($code);
        for ($i = 0; $i < $length; $i++) {
            $char = htmlspecialchars($code[$i], ENT_QUOTES, 'UTF-8');
            $y = random_int(24, 31);
            $angle = random_int(-12, 12);
            $color = sprintf('rgb(%d,%d,%d)', random_int(20, 70), random_int(40, 100), random_int(120, 200));
            $chars .= "<text x=\"{$x}\" y=\"{$y}\" fill=\"{$color}\" font-family=\"monospace\" font-size=\"21\" font-weight=\"700\" transform=\"rotate({$angle} {$x} {$y})\">{$char}</text>";
            $x += 22;
        }

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$width}\" height=\"{$height}\" viewBox=\"0 0 {$width} {$height}\">"
            . "<rect width=\"100%\" height=\"100%\" fill=\"rgb(244,247,251)\"/>"
            . $lines
            . $dots
            . $chars
            . '</svg>';
    }
}

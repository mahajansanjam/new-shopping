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
            imagedestroy($image);

            return response($pngData, 200, [
                'Content-Type' => 'image/png',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
        }

        return response($captchaCode, 200, ['Content-Type' => 'text/plain']);
    }
}

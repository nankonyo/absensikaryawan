<?php

use PHPUnit\Framework\TestCase;

class test_attendance_camera_mirror extends TestCase
{
    private function component(): string
    {
        $path = __DIR__ . '/../resources/views/components/attendance-camera.blade.php';

        $this->assertFileExists($path);

        return file_get_contents($path);
    }

    private function tag(string $html, string $pattern, string $label): string
    {
        $this->assertSame(1, preg_match($pattern, $html, $match), $label);

        return $match[0];
    }

    public function test_video_preview_is_mirrored(): void
    {
        $video = $this->tag($this->component(), '/<video\b[^>]*>/s', 'tag <video> tidak ditemukan');

        $this->assertStringContainsString('-scale-x-100', $video, 'preview video harus dicerminkan');
    }

    public function test_captured_preview_is_mirrored(): void
    {
        $img = $this->tag($this->component(), '/<img\b[^>]*x-ref="preview"[^>]*>/s', 'tag <img x-ref="preview"> tidak ditemukan');

        $this->assertStringContainsString('-scale-x-100', $img, 'preview foto hasil capture harus dicerminkan');
    }

    public function test_mirror_uses_transform_not_scale_property(): void
    {
        // Properti CSS `scale` diterapkan di luar transform, jadi translate -50%
        // ikut terbalik dan video bergeser keluar layar (layar penampil hitam).
        $html = $this->component();

        $this->assertStringNotContainsString('style="scale:', $html, 'cermin tidak boleh pakai properti CSS scale');
    }

    public function test_saved_photo_keeps_original_orientation(): void
    {
        $html = $this->component();

        $this->assertSame(1, preg_match('/drawFrame\(\)\s*\{(.*?)\n            \},/s', $html, $match), 'fungsi drawFrame tidak ditemukan');
        $this->assertStringNotContainsString('scale(-1', $match[1], 'foto tersimpan tidak boleh ikut dicerminkan');
        $this->assertStringNotContainsString('scale(1', $match[1], 'foto tersimpan tidak boleh ikut dicerminkan');
    }

    public function test_face_detection_warmup_tidak_menggantung_lama(): void
    {
        $html = $this->component();
        $cdn = file_get_contents(__DIR__ . '/../public/cdn/face-match.js');

        $this->assertStringContainsString('const cameraReady = this.startCamera();', $html, 'kamera & detektor harus jalan paralel');
        $this->assertStringContainsString('this.startFaceAutoCapture();', $html);
        $this->assertStringContainsString("await this.withTimeout(window.FaceMatch.loadDetector(), 5000, 'detector timeout')", $html);
        $this->assertStringContainsString("await this.withTimeout(window.FaceMatch.detect(video), 2500, 'detect timeout')", $html);
        $this->assertStringContainsString('Date.now() - startedAt < 5000', $html);
        $this->assertStringContainsString('Date.now() - detectStartedAt > 6000', $html);
        $this->assertStringContainsString('inputSize: 320', $cdn);
        $this->assertStringNotContainsString('options(416)', $cdn);
    }
}

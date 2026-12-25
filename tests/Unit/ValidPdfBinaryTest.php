<?php

namespace Tests\Unit;

use App\Rules\ValidPdfBinary;
use App\Support\SamplePdfGenerator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ValidPdfBinaryTest extends TestCase
{
    public function test_valid_pdf_binary_passes_validation(): void
    {
        $pdf = UploadedFile::fake()->createWithContent(
            'manuel.pdf',
            SamplePdfGenerator::buildMultiPagePdf(['Page 1'])
        );

        $validator = Validator::make(['pdf' => $pdf], ['pdf' => [new ValidPdfBinary]]);

        $this->assertFalse($validator->fails());
    }

    public function test_text_file_renamed_to_pdf_is_rejected(): void
    {
        $fakePdf = UploadedFile::fake()->createWithContent(
            'faux-document.pdf',
            'Ceci est un fichier texte brut qui tente de se faire passer pour un PDF.'
        );

        $validator = Validator::make(['pdf' => $fakePdf], ['pdf' => [new ValidPdfBinary]]);

        $this->assertTrue($validator->fails());
        $this->assertNotEmpty($validator->errors()->first('pdf'));
    }

    public function test_oversized_pdf_above_50_megabytes_is_rejected(): void
    {
        $oversizedPdf = UploadedFile::fake()->createWithContent(
            'volumineux.pdf',
            SamplePdfGenerator::buildMultiPagePdf(['Page 1'])
        )->size(51201);

        $validator = Validator::make(['pdf' => $oversizedPdf], ['pdf' => [new ValidPdfBinary]]);

        $this->assertTrue($validator->fails());
        $this->assertStringContainsString('50 Mo', $validator->errors()->first('pdf'));
    }

    public function test_non_file_value_is_rejected(): void
    {
        $validator = Validator::make(['pdf' => 'not-a-file.pdf'], ['pdf' => [new ValidPdfBinary]]);

        $this->assertTrue($validator->fails());
        $this->assertNotEmpty($validator->errors()->first('pdf'));
    }

    public function test_spoofed_pdf_mime_without_pdf_signature_is_rejected(): void
    {
        $spoofed = UploadedFile::fake()
            ->createWithContent('spoofed.pdf', 'NOT-A-PDF-HEADER')
            ->mimeType('application/pdf');

        $validator = Validator::make(['pdf' => $spoofed], ['pdf' => [new ValidPdfBinary]]);

        $this->assertTrue($validator->fails());
        $this->assertStringContainsString('PDF', $validator->errors()->first('pdf'));
    }
}

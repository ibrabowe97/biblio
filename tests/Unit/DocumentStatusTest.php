<?php

namespace Tests\Unit;

use App\Enums\DocumentStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DocumentStatusTest extends TestCase
{
    public function test_document_status_backing_values_and_french_labels(): void
    {
        $this->assertSame('pending', DocumentStatus::Pending->value);
        $this->assertSame('changes_requested', DocumentStatus::ChangesRequested->value);
        $this->assertSame('approved', DocumentStatus::Approved->value);
        $this->assertSame('rejected', DocumentStatus::Rejected->value);

        $this->assertSame('En attente', DocumentStatus::Pending->label());
        $this->assertSame('Modifications demandées', DocumentStatus::ChangesRequested->label());
        $this->assertSame('Approuvé', DocumentStatus::Approved->label());
        $this->assertSame('Rejeté', DocumentStatus::Rejected->label());

        foreach (DocumentStatus::cases() as $status) {
            $this->assertNotEmpty($status->badgeClasses());
        }
    }

    public function test_public_visibility_and_author_edit_permissions(): void
    {
        $this->assertFalse(DocumentStatus::Pending->isPublic());
        $this->assertFalse(DocumentStatus::ChangesRequested->isPublic());
        $this->assertTrue(DocumentStatus::Approved->isPublic());
        $this->assertFalse(DocumentStatus::Rejected->isPublic());

        $this->assertTrue(DocumentStatus::Pending->canAuthorEdit());
        $this->assertTrue(DocumentStatus::ChangesRequested->canAuthorEdit());
        $this->assertFalse(DocumentStatus::Approved->canAuthorEdit());
        $this->assertFalse(DocumentStatus::Rejected->canAuthorEdit());
    }

    #[DataProvider('transitionMatrixProvider')]
    public function test_state_machine_transitions(
        DocumentStatus $from,
        DocumentStatus $to,
        bool $expectedAllowed
    ): void {
        $this->assertSame($expectedAllowed, $from->canTransitionTo($to));
    }

    /**
     * @return array<string, array{DocumentStatus, DocumentStatus, bool}>
     */
    public static function transitionMatrixProvider(): array
    {
        return [
            'pending to pending' => [DocumentStatus::Pending, DocumentStatus::Pending, true],
            'pending to approved' => [DocumentStatus::Pending, DocumentStatus::Approved, true],
            'pending to rejected' => [DocumentStatus::Pending, DocumentStatus::Rejected, true],
            'pending to changes_requested' => [DocumentStatus::Pending, DocumentStatus::ChangesRequested, true],

            'changes_requested to pending' => [DocumentStatus::ChangesRequested, DocumentStatus::Pending, true],
            'changes_requested to approved' => [DocumentStatus::ChangesRequested, DocumentStatus::Approved, true],
            'changes_requested to rejected' => [DocumentStatus::ChangesRequested, DocumentStatus::Rejected, true],
            'changes_requested to changes_requested' => [DocumentStatus::ChangesRequested, DocumentStatus::ChangesRequested, false],

            'approved to pending' => [DocumentStatus::Approved, DocumentStatus::Pending, false],
            'approved to approved' => [DocumentStatus::Approved, DocumentStatus::Approved, false],
            'approved to changes_requested' => [DocumentStatus::Approved, DocumentStatus::ChangesRequested, true],
            'approved to rejected' => [DocumentStatus::Approved, DocumentStatus::Rejected, true],

            'rejected to pending' => [DocumentStatus::Rejected, DocumentStatus::Pending, true],
            'rejected to changes_requested' => [DocumentStatus::Rejected, DocumentStatus::ChangesRequested, true],
            'rejected to approved' => [DocumentStatus::Rejected, DocumentStatus::Approved, true],
            'rejected to rejected' => [DocumentStatus::Rejected, DocumentStatus::Rejected, false],
        ];
    }
}

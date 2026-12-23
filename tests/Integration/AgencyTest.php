<?php

declare(strict_types=1);

use App\Core\Database;
use App\Models\Agency;
use PHPUnit\Framework\TestCase;

final class AgencyTest extends TestCase
{
    private Agency $agency;

    /** @var list<int> */
    private array $createdAgencyIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        // Protection avant toute écriture.
        self::assertSame('test', getenv('APP_ENV'));

        $pdo = Database::connect();

        self::assertSame(
            'covoiturage_test',
            $pdo->query('SELECT DATABASE()')->fetchColumn()
        );

        $this->agency = new Agency();
    }

    protected function tearDown(): void
    {
        // Nettoyage des agences créées par chaque test.
        foreach ($this->createdAgencyIds as $id) {
            $this->agency->delete($id);
        }

        $this->createdAgencyIds = [];

        parent::tearDown();
    }

    private function createTestAgency(): int
    {
        $ville = 'Test PHPUnit ' . bin2hex(random_bytes(6));

        $id = $this->agency->create($ville);

        $this->createdAgencyIds[] = $id;

        return $id;
    }

    public function testCreateAgency(): void
    {
        $id = $this->createTestAgency();

        self::assertGreaterThan(0, $id);

        $agency = $this->agency->findById($id);

        self::assertIsArray($agency);
        self::assertSame($id, (int) $agency['id_agence']);

        self::assertStringStartsWith(
            'Test PHPUnit ',
            $agency['ville']
        );
    }

    public function testUpdateAgency(): void
    {
        $id = $this->createTestAgency();

        $updated = $this->agency->update(
            $id,
            'Ville modifiée PHPUnit'
        );

        self::assertTrue($updated);

        $agency = $this->agency->findById($id);

        self::assertIsArray($agency);

        self::assertSame(
            'Ville modifiée PHPUnit',
            $agency['ville']
        );
    }

    public function testDeleteAgency(): void
    {
        $id = $this->createTestAgency();

        self::assertTrue($this->agency->exists($id));

        $deleted = $this->agency->delete($id);

        self::assertTrue($deleted);
        self::assertFalse($this->agency->exists($id));
        self::assertFalse($this->agency->findById($id));
    }
}
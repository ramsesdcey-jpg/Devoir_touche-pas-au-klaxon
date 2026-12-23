<?php

declare(strict_types=1);

use App\Core\Database;
use App\Models\Trip;
use PHPUnit\Framework\TestCase;

final class TripTest extends TestCase
{
    private Trip $trip;

    private int $departureAgencyId;
    private int $arrivalAgencyId;
    private int $ownerId;
    private int $otherUserId;
    private int $adminId;

    /** @var list<int> */
    private array $tripIds = [];

    /** @var list<int> */
    private array $agencyIds = [];

    /** @var list<int> */
    private array $userIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        // Ne jamais écrire dans la base principale.
        self::assertSame('test', getenv('APP_ENV'));

        $pdo = Database::connect();

        self::assertSame(
            'covoiturage_test',
            $pdo->query('SELECT DATABASE()')->fetchColumn()
        );

        $this->trip = new Trip();

        // Données fictives propres à chaque test.
        $this->departureAgencyId = $this->createAgency();
        $this->arrivalAgencyId = $this->createAgency();

        $this->ownerId = $this->createUser('utilisateur');
        $this->otherUserId = $this->createUser('utilisateur');
        $this->adminId = $this->createUser('admin');
    }

    private function createAgency(): int
    {
        $pdo = Database::connect();

        $ville = 'Test PHPUnit ' . bin2hex(random_bytes(6));

        $statement = $pdo->prepare(
            'INSERT INTO agences (ville) VALUES (:ville)'
        );

        $statement->execute(['ville' => $ville]);

        $id = (int) $pdo->lastInsertId();

        $this->agencyIds[] = $id;

        return $id;
    }

    private function createUser(string $role): int
    {
        $pdo = Database::connect();

        $token = bin2hex(random_bytes(8));

        $statement = $pdo->prepare(
            'INSERT INTO utilisateurs
                (nom, prenom, telephone, email, mot_de_passe, role)
             VALUES
                (:nom, :prenom, :telephone, :email, :password, :role)'
        );

        $statement->execute([
            'nom' => 'Test',
            'prenom' => 'PHPUnit',
            'telephone' => '0000000000',
            'email' => 'test-' . $token . '@example.invalid',
            'password' => password_hash(
                'MotDePasseFictif!',
                PASSWORD_DEFAULT
            ),
            'role' => $role,
        ]);

        $id = (int) $pdo->lastInsertId();

        $this->userIds[] = $id;

        return $id;
    }

    /**
     * @return array<string, int|string>
     */
    private function tripData(): array
    {
        $departure = new DateTimeImmutable('+3 days');
        $arrival = $departure->modify('+2 hours');

        return [
            'agence_depart' => $this->departureAgencyId,
            'agence_arrivee' => $this->arrivalAgencyId,
            'depart_at' => $departure->format('Y-m-d H:i:s'),
            'arrivee_at' => $arrival->format('Y-m-d H:i:s'),
            'places_total' => 4,
            'places_disponibles' => 3,
            'utilisateur' => $this->ownerId,
        ];
    }

    private function createTrip(): int
    {
        $id = $this->trip->create($this->tripData());

        $this->tripIds[] = $id;

        return $id;
    }

    /**
     * @return array<string, int|string>
     */
    private function updatedTripData(): array
    {
        $data = $this->tripData();

        $departure = new DateTimeImmutable('+5 days');

        $data['depart_at'] = $departure->format('Y-m-d H:i:s');
        $data['arrivee_at'] = $departure
            ->modify('+3 hours')
            ->format('Y-m-d H:i:s');

        $data['places_total'] = 5;
        $data['places_disponibles'] = 2;

        return $data;
    }

    public function testCreateTrip(): void
    {
        $id = $this->createTrip();

        self::assertGreaterThan(0, $id);

        $saved = $this->trip->findById($id);

        self::assertIsArray($saved);

        self::assertSame(
            $this->ownerId,
            (int) $saved['id_utilisateur']
        );

        self::assertSame(
            $this->departureAgencyId,
            (int) $saved['id_agence_depart']
        );

        self::assertSame(3, (int) $saved['places_disponibles']);
    }

    public function testOwnerCanUpdateTrip(): void
    {
        $id = $this->createTrip();

        $result = $this->trip->update(
            $id,
            $this->updatedTripData(),
            $this->ownerId,
            false
        );

        self::assertTrue($result);

        $saved = $this->trip->findById($id);

        self::assertIsArray($saved);
        self::assertSame(5, (int) $saved['places_total']);
        self::assertSame(2, (int) $saved['places_disponibles']);
    }

    public function testOtherUserCannotUpdateTrip(): void
    {
        $id = $this->createTrip();

        $before = $this->trip->findById($id);
        self::assertIsArray($before);

        $this->trip->update(
            $id,
            $this->updatedTripData(),
            $this->otherUserId,
            false
        );

        $after = $this->trip->findById($id);

        self::assertSame($before, $after);
    }

    public function testAdminCanUpdateTrip(): void
    {
        $id = $this->createTrip();

        $result = $this->trip->update(
            $id,
            $this->updatedTripData(),
            $this->adminId,
            true
        );

        self::assertTrue($result);

        $saved = $this->trip->findById($id);

        self::assertIsArray($saved);
        self::assertSame(5, (int) $saved['places_total']);
        self::assertSame(2, (int) $saved['places_disponibles']);
    }

    public function testOtherUserCannotDeleteTrip(): void
    {
        $id = $this->createTrip();

        $deleted = $this->trip->delete(
            $id,
            $this->otherUserId,
            false
        );

        self::assertFalse($deleted);
        self::assertIsArray($this->trip->findById($id));
    }

    public function testOwnerCanDeleteTrip(): void
    {
        $id = $this->createTrip();

        $deleted = $this->trip->delete(
            $id,
            $this->ownerId,
            false
        );

        self::assertTrue($deleted);
        self::assertFalse($this->trip->findById($id));
    }

    public function testAdminCanDeleteTrip(): void
    {
        $id = $this->createTrip();

        $deleted = $this->trip->delete(
            $id,
            $this->adminId,
            true
        );

        self::assertTrue($deleted);
        self::assertFalse($this->trip->findById($id));
    }

    public function testCannotCreateTripWithSameAgencies(): void
    {
        $data = $this->tripData();

        $data['agence_arrivee'] = $this->departureAgencyId;

        $this->expectException(PDOException::class);

        $this->trip->create($data);
    }

    protected function tearDown(): void
    {
        $pdo = Database::connect();

        // Respecter l'ordre des clés étrangères.
        // On supprime les trajets avant leurs références.

        $deleteTrip = $pdo->prepare(
            'DELETE FROM trajets WHERE id_trajet = :id'
        );

        foreach ($this->tripIds as $id) {
            $deleteTrip->execute(['id' => $id]);
        }

        $deleteUser = $pdo->prepare(
            'DELETE FROM utilisateurs WHERE id_utilisateur = :id'
        );

        foreach ($this->userIds as $id) {
            $deleteUser->execute(['id' => $id]);
        }

        $deleteAgency = $pdo->prepare(
            'DELETE FROM agences WHERE id_agence = :id'
        );

        foreach ($this->agencyIds as $id) {
            $deleteAgency->execute(['id' => $id]);
        }

        parent::tearDown();
    }
}
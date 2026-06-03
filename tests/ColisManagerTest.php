<?php

namespace Tests;

use App\ColisManager;
use PHPUnit\Framework\TestCase;

class ColisManagerTest extends TestCase
{
    private string $tmpFile;

    protected function setUp(): void
    {
        $this->tmpFile = tempnam(sys_get_temp_dir(), 'colis_test_') . '.json';
        file_put_contents($this->tmpFile, '[]');
    }

    protected function tearDown(): void
    {
        if (file_exists($this->tmpFile)) {
            unlink($this->tmpFile);
        }
    }

    // ---------------------------------------------------------------
    // loadColis
    // ---------------------------------------------------------------

    public function testLoadColisReturnsEmptyArrayWhenFileDoesNotExist(): void
    {
        $manager = new ColisManager('/tmp/nonexistent_' . uniqid() . '.json');
        $this->assertSame([], $manager->loadColis());
    }

    public function testLoadColisReturnsEmptyArrayWhenFileIsEmpty(): void
    {
        file_put_contents($this->tmpFile, '');
        $manager = new ColisManager($this->tmpFile);
        $this->assertSame([], $manager->loadColis());
    }

    public function testLoadColisReturnsEmptyArrayWhenJsonIsInvalid(): void
    {
        file_put_contents($this->tmpFile, '{invalid json}');
        $manager = new ColisManager($this->tmpFile);
        $this->assertSame([], $manager->loadColis());
    }

    public function testLoadColisReturnsEmptyArrayForEmptyJsonArray(): void
    {
        file_put_contents($this->tmpFile, '[]');
        $manager = new ColisManager($this->tmpFile);
        $this->assertSame([], $manager->loadColis());
    }

    public function testLoadColisReturnsParsedData(): void
    {
        $data = [
            ['numero' => '001', 'Client' => 'Alice', 'telephone' => '123', 'description' => 'Box', 'statut' => 'EN ATTENTE'],
        ];
        file_put_contents($this->tmpFile, json_encode($data));

        $manager = new ColisManager($this->tmpFile);
        $result = $manager->loadColis();

        $this->assertCount(1, $result);
        $this->assertSame('001', $result[0]['numero']);
        $this->assertSame('Alice', $result[0]['Client']);
    }

    public function testLoadColisReturnsMultipleParcels(): void
    {
        $data = [
            ['numero' => '001', 'Client' => 'Alice', 'telephone' => '123', 'description' => 'Box', 'statut' => 'EN ATTENTE'],
            ['numero' => '002', 'Client' => 'Bob', 'telephone' => '456', 'description' => 'Envelope', 'statut' => 'LIVRE'],
        ];
        file_put_contents($this->tmpFile, json_encode($data));

        $manager = new ColisManager($this->tmpFile);
        $result = $manager->loadColis();

        $this->assertCount(2, $result);
        $this->assertSame('Bob', $result[1]['Client']);
    }

    public function testLoadColisReturnsEmptyArrayWhenJsonIsScalar(): void
    {
        file_put_contents($this->tmpFile, '"hello"');
        $manager = new ColisManager($this->tmpFile);
        $this->assertSame([], $manager->loadColis());
    }

    // ---------------------------------------------------------------
    // saveColis
    // ---------------------------------------------------------------

    public function testSaveColisReturnsFalseWhenJsonEncodeFails(): void
    {
        $manager = new ColisManager($this->tmpFile);
        // NAN cannot be encoded to JSON
        $data = [['value' => NAN]];
        $this->assertFalse($manager->saveColis($data));
    }

    public function testSaveColisWritesJsonToFile(): void
    {
        $manager = new ColisManager($this->tmpFile);
        $data = [
            ['numero' => '001', 'Client' => 'Alice', 'telephone' => '123', 'description' => 'Box', 'statut' => 'EN ATTENTE'],
        ];

        $this->assertTrue($manager->saveColis($data));

        $content = file_get_contents($this->tmpFile);
        $decoded = json_decode($content, true);
        $this->assertCount(1, $decoded);
        $this->assertSame('001', $decoded[0]['numero']);
    }

    public function testSaveColisOverwritesExistingFile(): void
    {
        $manager = new ColisManager($this->tmpFile);
        $manager->saveColis([['numero' => '001', 'Client' => 'A', 'telephone' => '1', 'description' => 'x', 'statut' => 'EN ATTENTE']]);
        $manager->saveColis([['numero' => '002', 'Client' => 'B', 'telephone' => '2', 'description' => 'y', 'statut' => 'LIVRE']]);

        $decoded = json_decode(file_get_contents($this->tmpFile), true);
        $this->assertCount(1, $decoded);
        $this->assertSame('002', $decoded[0]['numero']);
    }

    public function testSaveColisWritesEmptyArray(): void
    {
        $manager = new ColisManager($this->tmpFile);
        $this->assertTrue($manager->saveColis([]));
        $this->assertSame('[]', file_get_contents($this->tmpFile));
    }

    public function testSaveColisPreservesUnicode(): void
    {
        $manager = new ColisManager($this->tmpFile);
        $data = [['numero' => '001', 'Client' => 'André Müller', 'telephone' => '123', 'description' => 'Côte d\'Ivoire', 'statut' => 'EN COURS']];

        $manager->saveColis($data);
        $decoded = json_decode(file_get_contents($this->tmpFile), true);
        $this->assertSame('André Müller', $decoded[0]['Client']);
        $this->assertSame("Côte d'Ivoire", $decoded[0]['description']);
    }

    // ---------------------------------------------------------------
    // buildColisFromPost
    // ---------------------------------------------------------------

    public function testBuildColisFromPostWithCompleteData(): void
    {
        $post = [
            'numero' => '001',
            'client' => 'Alice',
            'telephone' => '0612345678',
            'description' => 'Fragile parcel',
            'statut' => 'EN ATTENTE',
        ];

        $result = ColisManager::buildColisFromPost($post);

        $this->assertSame('001', $result['numero']);
        $this->assertSame('Alice', $result['Client']);
        $this->assertSame('0612345678', $result['telephone']);
        $this->assertSame('Fragile parcel', $result['description']);
        $this->assertSame('EN ATTENTE', $result['statut']);
    }

    public function testBuildColisFromPostWithMissingKeys(): void
    {
        $result = ColisManager::buildColisFromPost([]);

        $this->assertSame('', $result['numero']);
        $this->assertSame('', $result['Client']);
        $this->assertSame('', $result['telephone']);
        $this->assertSame('', $result['description']);
        $this->assertSame('', $result['statut']);
    }

    public function testBuildColisFromPostWithPartialData(): void
    {
        $result = ColisManager::buildColisFromPost(['numero' => '999', 'client' => 'Bob']);

        $this->assertSame('999', $result['numero']);
        $this->assertSame('Bob', $result['Client']);
        $this->assertSame('', $result['telephone']);
    }

    // ---------------------------------------------------------------
    // validateColis
    // ---------------------------------------------------------------

    public function testValidateColisPassesWithValidData(): void
    {
        $colis = ['numero' => '001', 'Client' => 'Alice', 'telephone' => '123', 'description' => 'Box', 'statut' => 'EN ATTENTE'];
        $this->assertSame([], ColisManager::validateColis($colis));
    }

    public function testValidateColisFailsWhenNumeroIsEmpty(): void
    {
        $colis = ['numero' => '', 'Client' => 'Alice', 'telephone' => '123', 'statut' => 'EN ATTENTE'];
        $errors = ColisManager::validateColis($colis);
        $this->assertContains('Le numéro de suivi est requis.', $errors);
    }

    public function testValidateColisFailsWhenClientIsEmpty(): void
    {
        $colis = ['numero' => '001', 'Client' => '', 'telephone' => '123', 'statut' => 'EN ATTENTE'];
        $errors = ColisManager::validateColis($colis);
        $this->assertContains('Le nom du client est requis.', $errors);
    }

    public function testValidateColisFailsWhenTelephoneIsEmpty(): void
    {
        $colis = ['numero' => '001', 'Client' => 'Alice', 'telephone' => '', 'statut' => 'EN ATTENTE'];
        $errors = ColisManager::validateColis($colis);
        $this->assertContains('Le numéro de téléphone est requis.', $errors);
    }

    public function testValidateColisFailsWithInvalidStatut(): void
    {
        $colis = ['numero' => '001', 'Client' => 'Alice', 'telephone' => '123', 'statut' => 'INVALID'];
        $errors = ColisManager::validateColis($colis);
        $this->assertContains('Le statut est invalide.', $errors);
    }

    public function testValidateColisAcceptsAllValidStatuts(): void
    {
        foreach (['EN ATTENTE', 'EN COURS', 'LIVRE'] as $statut) {
            $colis = ['numero' => '001', 'Client' => 'Alice', 'telephone' => '123', 'statut' => $statut];
            $this->assertSame([], ColisManager::validateColis($colis), "Statut '$statut' should be valid");
        }
    }

    public function testValidateColisReturnsMultipleErrors(): void
    {
        $colis = ['numero' => '', 'Client' => '', 'telephone' => ''];
        $errors = ColisManager::validateColis($colis);
        $this->assertCount(3, $errors);
    }

    public function testValidateColisAllowsEmptyStatut(): void
    {
        $colis = ['numero' => '001', 'Client' => 'Alice', 'telephone' => '123', 'statut' => ''];
        $this->assertSame([], ColisManager::validateColis($colis));
    }

    public function testValidateColisFailsWithWhitespaceOnlyNumero(): void
    {
        $colis = ['numero' => '   ', 'Client' => 'Alice', 'telephone' => '123', 'statut' => 'EN ATTENTE'];
        $errors = ColisManager::validateColis($colis);
        $this->assertContains('Le numéro de suivi est requis.', $errors);
    }

    public function testValidateColisWithMissingKeys(): void
    {
        $errors = ColisManager::validateColis([]);
        $this->assertCount(3, $errors);
    }

    // ---------------------------------------------------------------
    // addColis
    // ---------------------------------------------------------------

    public function testAddColisAppendsToEmptyFile(): void
    {
        $manager = new ColisManager($this->tmpFile);
        $colis = ['numero' => '001', 'Client' => 'Alice', 'telephone' => '123', 'description' => 'Box', 'statut' => 'EN ATTENTE'];

        $this->assertTrue($manager->addColis($colis));

        $data = json_decode(file_get_contents($this->tmpFile), true);
        $this->assertCount(1, $data);
        $this->assertSame('Alice', $data[0]['Client']);
    }

    public function testAddColisAppendsToExistingData(): void
    {
        $initial = [['numero' => '001', 'Client' => 'Alice', 'telephone' => '123', 'description' => 'Box', 'statut' => 'EN ATTENTE']];
        file_put_contents($this->tmpFile, json_encode($initial));

        $manager = new ColisManager($this->tmpFile);
        $colis = ['numero' => '002', 'Client' => 'Bob', 'telephone' => '456', 'description' => 'Envelope', 'statut' => 'LIVRE'];
        $this->assertTrue($manager->addColis($colis));

        $data = json_decode(file_get_contents($this->tmpFile), true);
        $this->assertCount(2, $data);
        $this->assertSame('Bob', $data[1]['Client']);
    }

    public function testAddMultipleColisSequentially(): void
    {
        $manager = new ColisManager($this->tmpFile);

        for ($i = 1; $i <= 3; $i++) {
            $manager->addColis(['numero' => sprintf('%03d', $i), 'Client' => "Client$i", 'telephone' => "00$i", 'description' => "Desc$i", 'statut' => 'EN ATTENTE']);
        }

        $data = json_decode(file_get_contents($this->tmpFile), true);
        $this->assertCount(3, $data);
        $this->assertSame('003', $data[2]['numero']);
    }

    // ---------------------------------------------------------------
    // searchColis
    // ---------------------------------------------------------------

    public function testSearchColisReturnsAllWhenQueryIsEmpty(): void
    {
        $list = [
            ['numero' => '001', 'Client' => 'Alice'],
            ['numero' => '002', 'Client' => 'Bob'],
        ];
        $this->assertCount(2, ColisManager::searchColis($list, ''));
    }

    public function testSearchColisReturnsAllWhenQueryIsWhitespace(): void
    {
        $list = [['numero' => '001', 'Client' => 'Alice']];
        $this->assertCount(1, ColisManager::searchColis($list, '   '));
    }

    public function testSearchColisFiltersByNumero(): void
    {
        $list = [
            ['numero' => '001', 'Client' => 'Alice'],
            ['numero' => '002', 'Client' => 'Bob'],
        ];
        $result = ColisManager::searchColis($list, '001');
        $this->assertCount(1, $result);
        $this->assertSame('Alice', $result[0]['Client']);
    }

    public function testSearchColisFiltersByClientName(): void
    {
        $list = [
            ['numero' => '001', 'Client' => 'Alice'],
            ['numero' => '002', 'Client' => 'Bob'],
        ];
        $result = ColisManager::searchColis($list, 'bob');
        $this->assertCount(1, $result);
        $this->assertSame('002', $result[0]['numero']);
    }

    public function testSearchColisIsCaseInsensitive(): void
    {
        $list = [['numero' => '001', 'Client' => 'Alice']];
        $this->assertCount(1, ColisManager::searchColis($list, 'ALICE'));
        $this->assertCount(1, ColisManager::searchColis($list, 'alice'));
        $this->assertCount(1, ColisManager::searchColis($list, 'Alice'));
    }

    public function testSearchColisMatchesTelephone(): void
    {
        $list = [
            ['numero' => '001', 'Client' => 'Alice', 'telephone' => '0612345678'],
            ['numero' => '002', 'Client' => 'Bob', 'telephone' => '0698765432'],
        ];
        $result = ColisManager::searchColis($list, '0612');
        $this->assertCount(1, $result);
        $this->assertSame('Alice', $result[0]['Client']);
    }

    public function testSearchColisMatchesStatut(): void
    {
        $list = [
            ['numero' => '001', 'Client' => 'Alice', 'statut' => 'EN ATTENTE'],
            ['numero' => '002', 'Client' => 'Bob', 'statut' => 'LIVRE'],
        ];
        $result = ColisManager::searchColis($list, 'livre');
        $this->assertCount(1, $result);
        $this->assertSame('Bob', $result[0]['Client']);
    }

    public function testSearchColisReturnsEmptyWhenNoMatch(): void
    {
        $list = [['numero' => '001', 'Client' => 'Alice']];
        $this->assertSame([], ColisManager::searchColis($list, 'zzz'));
    }

    public function testSearchColisPartialMatch(): void
    {
        $list = [['numero' => '001', 'Client' => 'Alice Dupont']];
        $this->assertCount(1, ColisManager::searchColis($list, 'dupo'));
    }

    public function testSearchColisReindexesKeys(): void
    {
        $list = [
            ['numero' => '001', 'Client' => 'Alice'],
            ['numero' => '002', 'Client' => 'Bob'],
            ['numero' => '003', 'Client' => 'Charlie'],
        ];
        $result = ColisManager::searchColis($list, 'charlie');
        $this->assertCount(1, $result);
        $this->assertArrayHasKey(0, $result);
    }

    // ---------------------------------------------------------------
    // findByNumero
    // ---------------------------------------------------------------

    public function testFindByNumeroReturnsMatchingColis(): void
    {
        $list = [
            ['numero' => '001', 'Client' => 'Alice'],
            ['numero' => '002', 'Client' => 'Bob'],
        ];
        $result = ColisManager::findByNumero($list, '002');
        $this->assertNotNull($result);
        $this->assertSame('Bob', $result['Client']);
    }

    public function testFindByNumeroReturnsNullWhenNotFound(): void
    {
        $list = [['numero' => '001', 'Client' => 'Alice']];
        $this->assertNull(ColisManager::findByNumero($list, '999'));
    }

    public function testFindByNumeroReturnsNullOnEmptyList(): void
    {
        $this->assertNull(ColisManager::findByNumero([], '001'));
    }

    public function testFindByNumeroIsExactMatch(): void
    {
        $list = [['numero' => '001', 'Client' => 'Alice']];
        $this->assertNull(ColisManager::findByNumero($list, '00'));
        $this->assertNull(ColisManager::findByNumero($list, '0010'));
    }

    // ---------------------------------------------------------------
    // Integration-style: buildColisFromPost → validate → add → load
    // ---------------------------------------------------------------

    public function testFullWorkflowBuildValidateAddLoad(): void
    {
        $manager = new ColisManager($this->tmpFile);

        $post = ['numero' => 'TRK-100', 'client' => 'Marie', 'telephone' => '0700000000', 'description' => 'Laptop', 'statut' => 'EN COURS'];
        $colis = ColisManager::buildColisFromPost($post);
        $errors = ColisManager::validateColis($colis);
        $this->assertSame([], $errors);

        $manager->addColis($colis);

        $loaded = $manager->loadColis();
        $this->assertCount(1, $loaded);
        $this->assertSame('TRK-100', $loaded[0]['numero']);
        $this->assertSame('Marie', $loaded[0]['Client']);
    }

    public function testFullWorkflowSearchAfterMultipleAdds(): void
    {
        $manager = new ColisManager($this->tmpFile);

        $manager->addColis(ColisManager::buildColisFromPost(['numero' => '001', 'client' => 'Alice', 'telephone' => '111', 'description' => 'A', 'statut' => 'EN ATTENTE']));
        $manager->addColis(ColisManager::buildColisFromPost(['numero' => '002', 'client' => 'Bob', 'telephone' => '222', 'description' => 'B', 'statut' => 'LIVRE']));
        $manager->addColis(ColisManager::buildColisFromPost(['numero' => '003', 'client' => 'Alice Martin', 'telephone' => '333', 'description' => 'C', 'statut' => 'EN COURS']));

        $all = $manager->loadColis();
        $this->assertCount(3, $all);

        $alices = ColisManager::searchColis($all, 'alice');
        $this->assertCount(2, $alices);

        $found = ColisManager::findByNumero($all, '002');
        $this->assertNotNull($found);
        $this->assertSame('Bob', $found['Client']);
    }
}

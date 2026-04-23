<?php

namespace App\Tests\Controller;

use App\Entity\ArbreRune;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ArbreRuneControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;

    /** @var EntityRepository<ArbreRune> */
    private EntityRepository $arbreRuneRepository;
    private string $path = '/arbre/rune/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->arbreRuneRepository = $this->manager->getRepository(ArbreRune::class);

        foreach ($this->arbreRuneRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('ArbreRune index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'arbre_rune[NomArbre]' => 'Testing',
            'arbre_rune[LienImage]' => 'Testing',
        ]);

        self::assertResponseRedirects('/arbre/rune');

        self::assertSame(1, $this->arbreRuneRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new ArbreRune();
        $fixture->setNomArbre('My Title');
        $fixture->setLienImage('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('ArbreRune');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new ArbreRune();
        $fixture->setNomArbre('Value');
        $fixture->setLienImage('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'arbre_rune[NomArbre]' => 'Something New',
            'arbre_rune[LienImage]' => 'Something New',
        ]);

        self::assertResponseRedirects('/arbre/rune');

        $fixture = $this->arbreRuneRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getNomArbre());
        self::assertSame('Something New', $fixture[0]->getLienImage());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new ArbreRune();
        $fixture->setNomArbre('Value');
        $fixture->setLienImage('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/arbre/rune');
        self::assertSame(0, $this->arbreRuneRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}

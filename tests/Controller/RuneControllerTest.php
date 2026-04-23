<?php

namespace App\Tests\Controller;

use App\Entity\Rune;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RuneControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;

    /** @var EntityRepository<Rune> */
    private EntityRepository $runeRepository;
    private string $path = '/rune/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->runeRepository = $this->manager->getRepository(Rune::class);

        foreach ($this->runeRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Rune index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'rune[NomRune]' => 'Testing',
            'rune[Description]' => 'Testing',
            'rune[LineImage]' => 'Testing',
            'rune[Palier]' => 'Testing',
            'rune[IdArbre]' => 'Testing',
        ]);

        self::assertResponseRedirects('/rune');

        self::assertSame(1, $this->runeRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new Rune();
        $fixture->setNomRune('My Title');
        $fixture->setDescription('My Title');
        $fixture->setLineImage('My Title');
        $fixture->setPalier('My Title');
        $fixture->setIdArbre('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Rune');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new Rune();
        $fixture->setNomRune('Value');
        $fixture->setDescription('Value');
        $fixture->setLineImage('Value');
        $fixture->setPalier('Value');
        $fixture->setIdArbre('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'rune[NomRune]' => 'Something New',
            'rune[Description]' => 'Something New',
            'rune[LineImage]' => 'Something New',
            'rune[Palier]' => 'Something New',
            'rune[IdArbre]' => 'Something New',
        ]);

        self::assertResponseRedirects('/rune');

        $fixture = $this->runeRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getNomRune());
        self::assertSame('Something New', $fixture[0]->getDescription());
        self::assertSame('Something New', $fixture[0]->getLineImage());
        self::assertSame('Something New', $fixture[0]->getPalier());
        self::assertSame('Something New', $fixture[0]->getIdArbre());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new Rune();
        $fixture->setNomRune('Value');
        $fixture->setDescription('Value');
        $fixture->setLineImage('Value');
        $fixture->setPalier('Value');
        $fixture->setIdArbre('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/rune');
        self::assertSame(0, $this->runeRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}

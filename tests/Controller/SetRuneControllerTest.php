<?php

namespace App\Tests\Controller;

use App\Entity\SetRune;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SetRuneControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;

    /** @var EntityRepository<SetRune> */
    private EntityRepository $setRuneRepository;
    private string $path = '/set/rune/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->setRuneRepository = $this->manager->getRepository(SetRune::class);

        foreach ($this->setRuneRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('SetRune index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'set_rune[NbArbre]' => 'Testing',
            'set_rune[IdBuild]' => 'Testing',
            'set_rune[IdArbre]' => 'Testing',
        ]);

        self::assertResponseRedirects('/set/rune');

        self::assertSame(1, $this->setRuneRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new SetRune();
        $fixture->setNbArbre('My Title');
        $fixture->setIdBuild('My Title');
        $fixture->setIdArbre('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('SetRune');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new SetRune();
        $fixture->setNbArbre('Value');
        $fixture->setIdBuild('Value');
        $fixture->setIdArbre('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'set_rune[NbArbre]' => 'Something New',
            'set_rune[IdBuild]' => 'Something New',
            'set_rune[IdArbre]' => 'Something New',
        ]);

        self::assertResponseRedirects('/set/rune');

        $fixture = $this->setRuneRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getNbArbre());
        self::assertSame('Something New', $fixture[0]->getIdBuild());
        self::assertSame('Something New', $fixture[0]->getIdArbre());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new SetRune();
        $fixture->setNbArbre('Value');
        $fixture->setIdBuild('Value');
        $fixture->setIdArbre('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/set/rune');
        self::assertSame(0, $this->setRuneRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}

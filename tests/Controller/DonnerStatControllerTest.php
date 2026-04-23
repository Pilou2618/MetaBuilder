<?php

namespace App\Tests\Controller;

use App\Entity\DonnerStat;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DonnerStatControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;

    /** @var EntityRepository<DonnerStat> */
    private EntityRepository $donnerStatRepository;
    private string $path = '/donner/stat/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->donnerStatRepository = $this->manager->getRepository(DonnerStat::class);

        foreach ($this->donnerStatRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('DonnerStat index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'donner_stat[Valeur]' => 'Testing',
            'donner_stat[IdItem]' => 'Testing',
            'donner_stat[IdStat]' => 'Testing',
        ]);

        self::assertResponseRedirects('/donner/stat');

        self::assertSame(1, $this->donnerStatRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new DonnerStat();
        $fixture->setValeur('My Title');
        $fixture->setIdItem('My Title');
        $fixture->setIdStat('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('DonnerStat');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new DonnerStat();
        $fixture->setValeur('Value');
        $fixture->setIdItem('Value');
        $fixture->setIdStat('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'donner_stat[Valeur]' => 'Something New',
            'donner_stat[IdItem]' => 'Something New',
            'donner_stat[IdStat]' => 'Something New',
        ]);

        self::assertResponseRedirects('/donner/stat');

        $fixture = $this->donnerStatRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getValeur());
        self::assertSame('Something New', $fixture[0]->getIdItem());
        self::assertSame('Something New', $fixture[0]->getIdStat());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new DonnerStat();
        $fixture->setValeur('Value');
        $fixture->setIdItem('Value');
        $fixture->setIdStat('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/donner/stat');
        self::assertSame(0, $this->donnerStatRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}

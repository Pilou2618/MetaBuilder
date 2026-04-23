<?php

namespace App\Tests\Controller;

use App\Entity\PossedeStatBase;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PossedeStatBaseControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;

    /** @var EntityRepository<PossedeStatBase> */
    private EntityRepository $possedeStatBaseRepository;
    private string $path = '/possede/stat/base/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->possedeStatBaseRepository = $this->manager->getRepository(PossedeStatBase::class);

        foreach ($this->possedeStatBaseRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('PossedeStatBase index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'possede_stat_base[ValeurBase]' => 'Testing',
            'possede_stat_base[CroissanceParNiveau]' => 'Testing',
            'possede_stat_base[IdPersonnage]' => 'Testing',
            'possede_stat_base[IdStat]' => 'Testing',
        ]);

        self::assertResponseRedirects('/possede/stat/base');

        self::assertSame(1, $this->possedeStatBaseRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new PossedeStatBase();
        $fixture->setValeurBase('My Title');
        $fixture->setCroissanceParNiveau('My Title');
        $fixture->setIdPersonnage('My Title');
        $fixture->setIdStat('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('PossedeStatBase');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new PossedeStatBase();
        $fixture->setValeurBase('Value');
        $fixture->setCroissanceParNiveau('Value');
        $fixture->setIdPersonnage('Value');
        $fixture->setIdStat('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'possede_stat_base[ValeurBase]' => 'Something New',
            'possede_stat_base[CroissanceParNiveau]' => 'Something New',
            'possede_stat_base[IdPersonnage]' => 'Something New',
            'possede_stat_base[IdStat]' => 'Something New',
        ]);

        self::assertResponseRedirects('/possede/stat/base');

        $fixture = $this->possedeStatBaseRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getValeurBase());
        self::assertSame('Something New', $fixture[0]->getCroissanceParNiveau());
        self::assertSame('Something New', $fixture[0]->getIdPersonnage());
        self::assertSame('Something New', $fixture[0]->getIdStat());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new PossedeStatBase();
        $fixture->setValeurBase('Value');
        $fixture->setCroissanceParNiveau('Value');
        $fixture->setIdPersonnage('Value');
        $fixture->setIdStat('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/possede/stat/base');
        self::assertSame(0, $this->possedeStatBaseRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}

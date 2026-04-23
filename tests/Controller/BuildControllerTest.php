<?php

namespace App\Tests\Controller;

use App\Entity\Build;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class BuildControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;

    /** @var EntityRepository<Build> */
    private EntityRepository $buildRepository;
    private string $path = '/build/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->buildRepository = $this->manager->getRepository(Build::class);

        foreach ($this->buildRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Build index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'build[NomBuild]' => 'Testing',
            'build[DateCreation]' => 'Testing',
            'build[NiveauxCible]' => 'Testing',
            'build[IdPersonnage]' => 'Testing',
        ]);

        self::assertResponseRedirects('/build');

        self::assertSame(1, $this->buildRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new Build();
        $fixture->setNomBuild('My Title');
        $fixture->setDateCreation('My Title');
        $fixture->setNiveauxCible('My Title');
        $fixture->setIdPersonnage('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Build');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new Build();
        $fixture->setNomBuild('Value');
        $fixture->setDateCreation('Value');
        $fixture->setNiveauxCible('Value');
        $fixture->setIdPersonnage('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'build[NomBuild]' => 'Something New',
            'build[DateCreation]' => 'Something New',
            'build[NiveauxCible]' => 'Something New',
            'build[IdPersonnage]' => 'Something New',
        ]);

        self::assertResponseRedirects('/build');

        $fixture = $this->buildRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getNomBuild());
        self::assertSame('Something New', $fixture[0]->getDateCreation());
        self::assertSame('Something New', $fixture[0]->getNiveauxCible());
        self::assertSame('Something New', $fixture[0]->getIdPersonnage());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new Build();
        $fixture->setNomBuild('Value');
        $fixture->setDateCreation('Value');
        $fixture->setNiveauxCible('Value');
        $fixture->setIdPersonnage('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/build');
        self::assertSame(0, $this->buildRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}

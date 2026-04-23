<?php

namespace App\Tests\Controller;

use App\Entity\Item;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ItemControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;

    /** @var EntityRepository<Item> */
    private EntityRepository $itemRepository;
    private string $path = '/item/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->itemRepository = $this->manager->getRepository(Item::class);

        foreach ($this->itemRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Item index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'item[NomItem]' => 'Testing',
            'item[LienImage]' => 'Testing',
            'item[Passif]' => 'Testing',
        ]);

        self::assertResponseRedirects('/item');

        self::assertSame(1, $this->itemRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new Item();
        $fixture->setNomItem('My Title');
        $fixture->setLienImage('My Title');
        $fixture->setPassif('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Item');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new Item();
        $fixture->setNomItem('Value');
        $fixture->setLienImage('Value');
        $fixture->setPassif('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'item[NomItem]' => 'Something New',
            'item[LienImage]' => 'Something New',
            'item[Passif]' => 'Something New',
        ]);

        self::assertResponseRedirects('/item');

        $fixture = $this->itemRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getNomItem());
        self::assertSame('Something New', $fixture[0]->getLienImage());
        self::assertSame('Something New', $fixture[0]->getPassif());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new Item();
        $fixture->setNomItem('Value');
        $fixture->setLienImage('Value');
        $fixture->setPassif('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/item');
        self::assertSame(0, $this->itemRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}

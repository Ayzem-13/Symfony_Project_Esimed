<?php

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Factory\ProjectFactory;
use Zenstruck\Foundry\Test\Factories;

class ProjectApiTest extends ApiTestCase
{
    use Factories;

    protected static ?bool $alwaysBootKernel = true;

    public function testGetProjects(): void
    {
        $response = static::createClient()->request('GET', '/api/projects');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertGreaterThanOrEqual(1, count($response->toArray()['member']));
    }

    public function testGetProject(): void
    {
        $project = ProjectFactory::createOne();

        static::createClient()->request('GET', '/api/projects/' . $project->getId());

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertJsonContains([
            'name' => $project->getName(),
            'slug' => $project->getSlug(),
        ]);
    }
}

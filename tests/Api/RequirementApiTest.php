<?php

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Factory\ProjectFactory;
use App\Factory\RequirementFactory;
use Zenstruck\Foundry\Test\Factories;

class RequirementApiTest extends ApiTestCase
{
    use Factories;

    protected static ?bool $alwaysBootKernel = true;

    public function testGetProjectRequirements(): void
    {
        $project = ProjectFactory::createOne();
        RequirementFactory::createMany(3, ['project' => $project]);

        $response = static::createClient()->request('GET', '/api/projects/' . $project->getId() . '/requirements');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertCount(3, $response->toArray()['member']);
    }

    public function testGetRequirement(): void
    {
        $requirement = RequirementFactory::createOne();

        static::createClient()->request('GET', '/api/requirements/' . $requirement->getId());

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertJsonContains([
            'description' => $requirement->getDescription(),
        ]);
    }
}

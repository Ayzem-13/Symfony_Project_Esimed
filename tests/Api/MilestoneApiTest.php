<?php

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Factory\MilestoneFactory;
use App\Factory\ProjectFactory;
use Zenstruck\Foundry\Test\Factories;

class MilestoneApiTest extends ApiTestCase
{
    use Factories;

    protected static ?bool $alwaysBootKernel = true;

    public function testGetProjectMilestones(): void
    {
        $project = ProjectFactory::createOne();
        MilestoneFactory::createMany(3, ['project' => $project]);

        $response = static::createClient()->request('GET', '/api/projects/' . $project->getId() . '/milestones');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertCount(3, $response->toArray()['member']);
    }

    public function testGetMilestone(): void
    {
        $milestone = MilestoneFactory::createOne();

        static::createClient()->request('GET', '/api/milestones/' . $milestone->getId());

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');
        $this->assertJsonContains([
            'label' => $milestone->getLabel(),
        ]);
    }
}

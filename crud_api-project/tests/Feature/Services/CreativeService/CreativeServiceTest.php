<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\CreativeService\CreativeService;
use App\Services\GuzzleHttpService\GuzzleHttpService;
use MaxGraphQL\FieldTypes\Enum;
use Mockery;

class CreativeServiceTest extends TestCase {

    public function test_createCreative_successful_with_get_platforms()
    {
        [
            'result' => $result,
            'description' => $description,
            'html' => $html,
            'type' => $type,
            'kktuCodes' => $kktuCodes,
            'brands' => $brands,
            'form' => $form,
            'format' => $format,
            'mediaData' => $mediaData,
            'textData' => $textData,
            'promotionContractsId' => $promotionContractsId,
            'promotionContracts' => $promotionContracts,
            'platformId' => $platformId,
            'platforms' => $platforms,
            'creativeData' => $creativeData
        ] = $this->generateTestData();

        $guzzleHttpServiceMock = Mockery::mock(GuzzleHttpService::class);

        $this->fetchCreativeGetSelfPromotionContracts($guzzleHttpServiceMock, $promotionContracts);

        $this->fetchCreativeGetPlatforms($guzzleHttpServiceMock, $platforms);

        $this->fetchCreateCreative($guzzleHttpServiceMock, $creativeData, [
            $promotionContractsId, 
            $form, 
            $platformId, 
            $type, 
            $description, 
            $kktuCodes, 
            $brands,
            $format,
            $textData,
            $mediaData
        ]);

        $creativeService = new CreativeService($guzzleHttpServiceMock);

        $creative = $creativeService->createCreative($description, $html, $type, $kktuCodes, $form, $format, $brands);

        $this->assertEquals($result, $creative);
    }

    public function test_createCreative_successful_with_create_platforms()
    {
        [
            'result' => $result,
            'description' => $description,
            'html' => $html,
            'type' => $type,
            'kktuCodes' => $kktuCodes,
            'brands' => $brands,
            'form' => $form,
            'format' => $format,
            'mediaData' => $mediaData,
            'textData' => $textData,
            'promotionContractsId' => $promotionContractsId,
            'promotionContracts' => $promotionContracts,
            'platformId' => $platformId,
            'emptyPlatforms' => $emptyPlatforms,
            'newPlatform' => $newPlatform,
            'creativeData' => $creativeData
        ] = $this->generateTestData();

        $guzzleHttpServiceMock = Mockery::mock(GuzzleHttpService::class);

        $this->fetchCreativeGetSelfPromotionContracts($guzzleHttpServiceMock, $promotionContracts);

        $this->fetchCreativeGetPlatforms($guzzleHttpServiceMock, $emptyPlatforms);

        $this->fetchCreativeCreatePlatform($guzzleHttpServiceMock, $newPlatform);

        $this->fetchCreateCreative($guzzleHttpServiceMock, $creativeData, [
            $promotionContractsId, 
            $form, 
            $platformId, 
            $type, 
            $description, 
            $kktuCodes, 
            $brands,
            $format,
            $textData,
            $mediaData
        ]);

        $creativeService = new CreativeService($guzzleHttpServiceMock);

        $creative = $creativeService->createCreative($description, $html, $type, $kktuCodes, $form, $format, $brands);

        $this->assertEquals($result, $creative);
    }

    private function fetchCreativeGetSelfPromotionContracts($guzzleHttpServiceMock, $return)
    {
        $guzzleHttpServiceMock
            ->shouldReceive('fetchCreativeGetSelfPromotionContracts')
            ->once()
            ->andReturn($return);
    }

    private function fetchCreativeGetPlatforms($guzzleHttpServiceMock, $return)
    {
        $guzzleHttpServiceMock
            ->shouldReceive('fetchCreativeGetPlatforms')
            ->once()
            ->andReturn($return);
    }

    private function fetchCreativeCreatePlatform($guzzleHttpServiceMock, $return)
    {
        $guzzleHttpServiceMock
            ->shouldReceive('fetchCreativeCreatePlatform')
            ->once()
            ->andReturn($return);
    }

    private function fetchCreateCreative($guzzleHttpServiceMock, $return, $args)
    {
        [
            $promotionContractsId, 
            $form, 
            $platformId, 
            $type, 
            $description, 
            $kktuCodes, 
            $brands,
            $format,
            $textData,
            $mediaData
        ] = $args;

        $guzzleHttpServiceMock
            ->shouldReceive('fetchCreateCreative')
            ->with(
                $promotionContractsId, 
                $form, 
                $platformId, 
                $type, 
                $description, 
                $kktuCodes, 
                $brands,
                $format,
                $textData,
                $mediaData
            )
            ->once()
            ->andReturn($return);
    }

    private function generateTestData(): array
    {
        $result = 'test_result';

        $description = 'description_test';
        $html = 'html_test';
        $type = 'type_test';
        $kktuCodes = ['kktu_codes_test'];
        $brands = ['brands_test'];
        $form = 'form_test';
        $format = 'format_test';

        $mediaData = [
            [
                'fileName' => 'file_name_test',
                'srcUrl' => 'src_url_test',
                'description' => 'description_test',
                'fileType' => new  Enum('IMAGE'),
                'isArchive' => false,
            ],
            [
                'fileName' => 'file_name_test',
                'srcUrl' => 'src_url_test',
                'description' => 'description_test',
                'fileType' => new  Enum('IMAGE'),
                'isArchive' => false,
            ]
        ];

        $textData = [$html];

        $promotionContractsId = '1231_test';
        $promotionContracts = [
            'response' => [
                'data' => [
                    'getSelfPromotionContracts' => [
                        'data' => [
                            'id' => $promotionContractsId
                        ]
                    ]
                ]
            ]
        ];

        $platformId = '1231_test';
        $platforms = [
            'response' => [
                'data' => [
                    'getPlatforms' => [
                        'data' => [
                            [
                                'type' => 'test_type',
                                'url'  => 'test_site_url',
                                'id'   => $platformId,
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $emptyPlatforms = [
            'response' => [
                'data' => [
                    'getPlatforms' => [
                        'data' => []
                    ]
                ]
            ]
        ];

        $newPlatform = [
            'response' => [
                'data' => [
                    'createPlatform' => [
                        'id' => $platformId
                    ]
                ]
            ]
        ];

        $creativeData = ['response' => ['data' => ['createCreative' => $result]]];

        return [
            'result' => $result,
            'description' => $description,
            'html' => $html,
            'type' => $type,
            'kktuCodes' => $kktuCodes,
            'brands' => $brands,
            'form' => $form,
            'format' => $format,
            'mediaData' => $mediaData,
            'textData' => $textData,
            'promotionContractsId' => $promotionContractsId,
            'promotionContracts' => $promotionContracts,
            'platformId' => $platformId,
            'platforms' => $platforms,
            'emptyPlatforms' => $emptyPlatforms,
            'newPlatform' => $newPlatform,
            'creativeData' => $creativeData
        ];
    }
}
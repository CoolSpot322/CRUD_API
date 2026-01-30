<?php 

namespace App\Services\GuzzleHttpService;

use App\Services\GuzzleHttpService\Core\GuzzleHttp;
use MaxGraphQL\Types\Mutation;
use MaxGraphQL\Types\Query;
use MaxGraphQL\FieldTypes\Enum;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Arr;

class GuzzleHttpService
{
    public function __construct(
        private GuzzleHttp $quzzleHttp
    ) {}

    public function fetchCreateCreative(
        string $selfPromotionContractsId,
        string $form,
        string $platformId,
        string $type,
        string $description,
        array $kktuCodes,
        array $brands,
        string $format,
        ?array $textData = null,
        ?array $mediaData = null
    ): array 
    {
        $mutation = new Mutation('createCreative');

        $mutationArguments = [
            'input' => [
                'finalContract' => ['connect' => $selfPromotionContractsId],
                'form' => new Enum($form),
                'platform' => ['connect' => $platformId],
                'type' => new Enum($type),
                'description' => $description,
                'kktuCodes' => $kktuCodes,
                'group' => [
                    'create' => [
                        'brands' => array_map(fn ($brand) => new Enum($brand), $brands),
                        'format' => new Enum($format),
                    ],
                ],
            ]
        ];

        if ($textData) {
            $mutationArguments['input']['textData'] = ['create' => $textData];
        }

        if ($mediaData) {
            $mutationArguments['input']['mediaData'] = $mediaData;
        }

        $mutation
            ->addArguments($mutationArguments)
            ->getPreparedQuery();

        $json = ['query' => mb_convert_encoding($mutation, "UTF-8")];    

        $guzzleHttp = $this->createGuzzleHttpForCreativeFetch();

        $guzzleHttp->setJson($json);

        return $guzzleHttp->sendRequest();
    }

    public function fetchGetCreatives(string $creativeId): array
    {
        $query = new Query('getCreatives');
        $query
            ->addArguments(['filter' => ['creativeId' => $creativeId]])
            ->addSelect(['data' => ['erid']])
            ->getPreparedQuery();

        $json = ['query' => mb_convert_encoding($query, "UTF-8")];

        $quzzleHttp = $this->createGuzzleHttpForCreativeFetch();

        $quzzleHttp->setJson($json);

        return $quzzleHttp->sendRequest();
    }

    public function fetchCreativeGetSelfPromotionContracts(): array
    {
        $query = new Query('getSelfPromotionContracts');
        $query
            ->addSelect(['data' => ['id']])
            ->getPreparedQuery();

        $json = ['query' => mb_convert_encoding($query, "UTF-8")];

        $quzzleHttp = $this->createGuzzleHttpForCreativeFetch();

        $quzzleHttp->setJson($json);

        return $quzzleHttp->sendRequest();
    }

    public function fetchCreativeCreatePlatform(): array
    {
        $siteUrl = 'https://www.matrix.ru_test/'; // Взять url из конфигов
        
        $mutation = new Mutation('createPlatform');
        $mutation
            ->addArguments([
                'input' => [
                    'name' => parse_url($siteUrl)['host'],
                    'type' => new Enum('SITE'),
                    'url' => $siteUrl
                ]
            ])
            ->addSelect([
                'id',
                'type',
                'name',
                'url',
                'isOwner',
                'status',
                'created_at',
                'updated_at'
            ])
            ->getPreparedQuery();
        
        $json = ['query' => mb_convert_encoding($mutation, "UTF-8")];

        $quzzleHttp = $this->createGuzzleHttpForCreativeFetch();

        $quzzleHttp->setJson($json);

        return $quzzleHttp->sendRequest();
    }

    public function fetchCreativeGetPlatforms(): array
    {
        $query = new Query('getPlatforms');
        $query
            ->addArguments([
                'first' => 15
            ])
            ->addSelect([
                'data' => [
                    'id',
                    'type',
                    'name',
                    'url',
                    'isOwner',
                    'status',
                    'created_at',
                    'updated_at'
                ]
            ])
            ->getPreparedQuery();

        $json = ['query' => mb_convert_encoding($query, "UTF-8")];
        
        $quzzleHttp = $this->createGuzzleHttpForCreativeFetch();

        $quzzleHttp->setJson($json);

        return $quzzleHttp->sendRequest();
    }

    public function fetchCreativeLogin(): array
    {
        $mutation = new Mutation('login');
        $mutation
            ->addArguments([
                'input' => [
                    'email' => 'test_meail', // email берём из конфигов
                    'password' => 'test_password', // password берём из конфигов
                    'team' => 'test_team', // team берём из конфигов
                ]
            ])
            ->addSelect(['token'])
            ->getPreparedQuery();

        $quzzleHttp = new GuzzleHttp;

        $uri = $quzzleHttp->getUri() . '?query=' . $mutation;

        $quzzleHttp
            ->setUri($uri)
            ->setHeaders(['Content-Type' => 'application/json'])
            ->setJson(['query' => $mutation]);

        return $quzzleHttp->sendRequest();
    }

    private function createGuzzleHttpForCreativeFetch()
    {
        $bearerToken = Cache::get('creative_bearer_token', null);
        if (!$bearerToken) {
            try {
                $creativeLogin = $this->fetchCreativeLogin();
                $bearerToken = Arr::get($creativeLogin['response'], 'data.login.token');

                Cache::put('creative_bearer_token', $bearerToken, 3600);
            } catch (\Exception $exception) {
                throw new \Exception($exception->getMessage());
            }
        }

        $testMode = true; // Добавить проверку на тестовый мод

        $quzzleHttp = new GuzzleHttp();
        $quzzleHttp
            ->setUri($testMode ? 'test_uri' : 'uri')
            ->setHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . ($testMode ? 'test_token' : $bearerToken)
            ]);

        return $quzzleHttp;
    }
}
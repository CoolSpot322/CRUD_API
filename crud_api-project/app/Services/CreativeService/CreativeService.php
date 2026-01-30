<?php

namespace App\Services\CreativeService;

use MaxGraphQL\FieldTypes\Enum;
use App\Services\GuzzleHttpService\GuzzleHttpService;
use Illuminate\Support\Arr;

class CreativeService
{
    public function __construct(
        private GuzzleHttpService $quzzleHttpService
    ) {}

    public function createCreative(
        string $description,
        string $html,
        string $type,
        array $kktuCodes,
        string $form,
        string $format,
        array $brands
    ) {
        try {
            $selfPromotionContractsId = $this->getSelfPromotionContractsId();
            $platformId = $this->getOrCreatePlatformId();

            $mediaData = $this->generateMediaDataFromHtml($html, $form);
            $textData = $this->generateTextDataFromHtml($html, $form);

            $response = $this->quzzleHttpService->fetchCreateCreative(
                $selfPromotionContractsId,
                $form,
                $platformId,
                $type,
                $description,
                $kktuCodes,
                $brands,
                $format,
                $textData,
                $mediaData
            );

            return Arr::get($response, 'response.data.createCreative');
        } catch (\Exception $exception) {
            throw new \Exception($exception->getMessage());
        }
    }

    public function generateEridModelByCreativeId(string $creativeId) // Должна возвращать модель элокмент модель креатива
    {
        $response = $this->quzzleHttpService->fetchGetCreatives($creativeId);

        $getCreativesData = Arr::get($response, 'response.data.getCreatives.data')[0];

        if ($getCreativesData['erid']) {
            // Здесь создаём модель креатива, записываем данные, сохраняем
            $eridModel = null;
        }

        return $eridModel;
    }

    private function getSelfPromotionContractsId()
    {
        $selfPromotionContracts = $this->quzzleHttpService->fetchCreativeGetSelfPromotionContracts();
        
        return Arr::get($selfPromotionContracts, 'response.data.getSelfPromotionContracts.data.id');
    }

    private function getOrCreatePlatformId()
    {
        $platforms = $this->quzzleHttpService->fetchCreativeGetPlatforms();
        $platformsArr = Arr::get($platforms, 'response.data.getPlatforms.data');

        $type = 'test_type'; // Нужно брать из конфигов
        $siteUrl = 'test_site_url'; // Нужно брать из конфигов
        foreach ($platformsArr as $platform) {
            if ($platform['type'] === $type && $platform['url'] === $siteUrl) {
                    return $platform['id'];
            }
        }

        $platform = $this->quzzleHttpService->fetchCreativeCreatePlatform();

        return Arr::get($platform, 'response.data.createPlatform.id');
    }

    private function generateTextDataFromHtml(string $html, string $form): ?array
    {
        $typesWithoutText = ['test_types_without_text']; // Берём из конфигов
        if (in_array($form, $typesWithoutText)) {
            return null;
        }

        // Прописать обработку долгло и мутарно. Скопировать с любого проекта,
        // Там куча фукнкции по обработка вроде "preg_replace('/<script[^>]*"
        // В проццессе большую часть нужно переносить в helper

        return [$html];
    }

    private function generateMediaDataFromHtml(string $html, string $form): ?array
    {
        $typesWithoutMedia = ['test_types_without_media']; // Берём из конфигов
        if (in_array($form, $typesWithoutMedia)) {
            return null;
        }

        // Прописать обработку долгло и мутарно. Скопировать с любого проекта,
        // В проццессе большую часть нужно переносить в helper

        return [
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
    }
}
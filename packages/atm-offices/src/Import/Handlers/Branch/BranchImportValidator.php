<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Import\Handlers\Branch;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Log\Logger;
use Illuminate\Validation\Factory;
use Tech\Atm\Office\Import\Handlers\ImportValidator;

class BranchImportValidator implements ImportValidator
{
    protected Factory $validator;

    protected Logger $logger;

    public function __construct()
    {
        $this->validator = app(Factory::class);
        $this->logger = app(Logger::class);
    }

    /**
     * @throws BindingResolutionException
     */
    public function validate(array $attributes): bool
    {
        if (is_array($attributes['misc'])) {
            $attributes['misc'] = '';
        }

        $validator = $this->validator->make($attributes, $this->rules());

        if ($validator->fails()) {
            $this->logger?->error('Validation error atm content', [
                'item' => $attributes,
                'errors' => $validator->errors()
            ]);

            return false;
        }

        return true;
    }

    protected function rules(): array
    {
        return [
            'name' => ['string', 'required'],
            'address' => ['string', 'required'],
            'city' => ['string', 'required'],
            'attributes.attributes' => ['array'],
            'language' => ['string', 'required'],
            'lat' => ['numeric', 'required'],
            'lon' => ['numeric', 'required'],
            'workhours' => ['string'],
            'bankPartnerRu' => ['string'],
            'bankPartnerEn' => ['string'],
            'misc' => ['string'],
            'currency' => ['array'],
        ];
    }
}

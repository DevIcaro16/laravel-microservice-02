<?php

namespace App\Services;

use Devicaro16\MicroservicesCommon\Services\Traits\ConsumeExternalService;

class CompanyService
{

    protected $token;
    protected $url;

    use ConsumeExternalService;

    public function __construct()
    {
        $this->token = config('services.micro_01.token');
        $this->url = config('services.micro_01.url');
    }


    public function getCompany(string $company)
    {
        return $this->request('get', "/companies/{$company}");
    }

}

?>
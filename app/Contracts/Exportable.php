<?php

namespace App\Contracts;

interface Exportable
{
    /**
     * @param array $filters Filter dari request URL
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function download(array $filters);
}

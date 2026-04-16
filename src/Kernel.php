<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;
    public function getCacheDir(): string
    {
        if ($this->getEnvironment() === 'local') {
            return '/tmp/mail-service/' . $this->getEnvironment() . '/var/cache';
        } else {
            return parent::getCacheDir();
        }
    }
}

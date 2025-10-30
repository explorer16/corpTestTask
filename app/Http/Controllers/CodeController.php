<?php

namespace App\Http\Controllers;

use App\Repositories\Eloquent\CodeRepository;
use App\Repositories\Interfaces\CodeRepositoryInterface;
use Illuminate\Http\Request;

class CodeController extends Controller
{
    private $repository;

    public function __construct(CodeRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
    public function saveCode()
    {
        $this->repository->saveSecondCode();
    }
}

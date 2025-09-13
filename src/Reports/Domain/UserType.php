<?php

namespace Reports\Domain;

enum UserType: string
{
    case EJECUTIVO='ejecutivo';
    case AUDITOR='auditor';
    case ANALISTA='analista';
}
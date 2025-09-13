<?php

namespace Reports\Domain;

enum ProcessingLevel: string
{
    case BASICO='basico';
    case DETALLADO='detallado';
    case ENCRIPTADO='encriptado';
}
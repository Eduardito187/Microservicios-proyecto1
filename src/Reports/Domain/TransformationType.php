<?php

namespace Reports\Domain;

class TransformationType
{
    const TRANSFORMATIONS_ENTITY = ['header', 'watermark', 'encrypt'];
    const TRANSFORMATIONS_COMPRESS = ['header','watermark','compress'];
}
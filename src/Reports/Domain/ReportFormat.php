<?php

namespace Reports\Domain;

enum ReportFormat
{
    case CSV;
    case PDF;
    case EXCEL;
}
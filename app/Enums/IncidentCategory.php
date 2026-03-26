<?php

namespace App\Enums;

enum IncidentCategory: string
{
    case Phishing           = 'Phishing';
    case Malware            = 'Malware';
    case Ransomware         = 'Ransomware';
    case UnauthorizedAccess = 'Unauthorized Access';
    case DDoS               = 'DDoS';
    case DataBreach         = 'Data Breach';
    case Other              = 'Other';
}

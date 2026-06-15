<?php

namespace App\Enums;

enum AttachmentType: string
{
    case Prescription = 'prescription';
    case MedicalReport = 'medical_report';
    case LabResult = 'lab_result';
    case RadiologyReport = 'radiology_report';
    case Image = 'image';
    case Pdf = 'pdf';
}

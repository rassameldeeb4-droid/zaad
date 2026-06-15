<?php

namespace App\Enums;

enum OrderStatus: string
{
    case New = 'new';
    case UnderReview = 'under_review';
    case Contacting = 'contacting';
    case Assigned = 'assigned';
    case Scheduled = 'scheduled';
    case InProgress = 'in_progress';
    case ReportUploaded = 'report_uploaded';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::New => 'جديد',
            self::UnderReview => 'قيد المراجعة',
            self::Contacting => 'جارٍ الاتصال',
            self::Assigned => 'تم التعيين',
            self::Scheduled => 'مجدول',
            self::InProgress => 'قيد التنفيذ',
            self::ReportUploaded => 'تم رفع التقرير',
            self::Completed => 'مكتمل',
            self::Cancelled => 'ملغي',
        };
    }
}

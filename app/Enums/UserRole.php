<?php

namespace App\Enums;

enum UserRole: string
{
    case Visitor = 'visitor';
    case Patient = 'patient';
    case Employee = 'employee';
    case Supervisor = 'supervisor';
    case Admin = 'admin';
}

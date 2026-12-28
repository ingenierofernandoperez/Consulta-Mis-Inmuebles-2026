<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseEnrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'course_enrollments';

    protected $fillable = [
        'course_id',
        'user_id',
        'enrollment_code',
        'full_name',
        'document_type',
        'document_number',
        'email',
        'phone',
        'city',
        'company_or_role',
        'modality_choice',
        'notes',
        'accepted_habeas_data',
        'accepted_terms',
        'status',
        'payment_status',
        'amount_paid',
        'payment_reference',
        'attendance_percent',
        'grade',
        'certificate_code',
        'certificate_issued_at',
        'source',
        'created_by',
        'updated_by',
    ];

    protected $dates = ['certificate_issued_at', 'deleted_at'];

    protected $casts = [
        'course_id' => 'integer',
        'user_id' => 'integer',
        'amount_paid' => 'float',
        'attendance_percent' => 'integer',
        'grade' => 'float',
    ];

    public const STATUSES = [
        'pendiente' => ['label' => 'Pendiente de Confirmación', 'bg' => '#fef3c7', 'color' => '#92400e'],
        'confirmado' => ['label' => 'Cupo Confirmado', 'bg' => '#dbeafe', 'color' => '#1d4ed8'],
        'asistio' => ['label' => 'En Asistencia', 'bg' => '#e0e7ff', 'color' => '#4338ca'],
        'aprobado' => ['label' => 'Aprobado / Certificado', 'bg' => '#dcfce7', 'color' => '#166534'],
        'cancelado' => ['label' => 'Cancelado', 'bg' => '#fee2e2', 'color' => '#991b1b'],
    ];

    public const PAYMENT_STATUSES = [
        'no_aplica' => ['label' => 'Gratuito / No Aplica', 'bg' => '#f1f5f9', 'color' => '#475569'],
        'pendiente' => ['label' => 'Pago Pendiente', 'bg' => '#fef3c7', 'color' => '#92400e'],
        'pagado' => ['label' => 'Pagado', 'bg' => '#dcfce7', 'color' => '#166534'],
        'becado' => ['label' => 'Becado / Convenio', 'bg' => '#f3e8ff', 'color' => '#6d28d9'],
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function statusMeta(): array
    {
        return self::STATUSES[$this->status] ?? self::STATUSES['pendiente'];
    }

    public function paymentStatusMeta(): array
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? self::PAYMENT_STATUSES['pendiente'];
    }

    public function hasCertificate(): bool
    {
        return !empty($this->certificate_code) && in_array($this->status, ['aprobado', 'asistio'], true);
    }

    public static function nextEnrollmentCode(): string
    {
        $year = date('Y');
        $next = ((int) self::withTrashed()->max('id')) + 1;
        $code = 'INS-' . $year . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        while (self::withTrashed()->where('enrollment_code', $code)->exists()) {
            $next++;
            $code = 'INS-' . $year . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        }
        return $code;
    }

    public static function generateCertificateCode(int $enrollmentId): string
    {
        $year = date('Y');
        $suffix = strtoupper(substr(hash('sha256', 'cmi-cert-' . $enrollmentId . '-' . microtime(true)), 0, 4));
        $code = 'CERT-CMI-' . $year . '-' . str_pad((string) $enrollmentId, 4, '0', STR_PAD_LEFT) . '-' . $suffix;
        while (self::withTrashed()->where('certificate_code', $code)->exists()) {
            $suffix = strtoupper(substr(hash('sha256', uniqid('cert', true)), 0, 4));
            $code = 'CERT-CMI-' . $year . '-' . str_pad((string) $enrollmentId, 4, '0', STR_PAD_LEFT) . '-' . $suffix;
        }
        return $code;
    }

    public function cleanWhatsappNumber(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->phone ?? ''));
        if ($digits === '') {
            return null;
        }
        if (strlen($digits) === 10 && str_starts_with($digits, '3')) {
            return '57' . $digits;
        }
        return $digits;
    }
}

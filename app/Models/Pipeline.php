<?php

namespace App\Models;

use App\Models\Stage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pipeline extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_id',
        'location_tracking',
        'invoice_no',
        'client_id',
        'position_id',
        'owner',
        'registration_code',
        'is_registration_unlocked',
        'registration_unlocked_by',
        'registration_unlocked_at',
        'created_by',
    ];

    public function unlockedByUser()
    {
        return $this->belongsTo(User::class, 'registration_unlocked_by');
    }

    /**
     * Determine lock status and permissions for registration code.
     * 1. <= 3 days from joining date: anyone can add/edit.
     * 2. > 3 days: locked.
     * 3. If unlocked (is_registration_unlocked == 1): anyone can add/edit.
     * 4. Unlock permissions:
     *    - general_manager: can unlock within 5 days of locking (joining_date + 8 days).
     *    - admin: can unlock anytime.
     */
    public function getRegistrationLockInfo()
    {
        $joiningDateRaw = $this->joining_date ?? ($this->created_at ? $this->created_at->format('Y-m-d') : null);
        if (!$joiningDateRaw) {
            return [
                'is_locked' => false,
                'is_unlocked' => (bool) $this->is_registration_unlocked,
                'can_submit' => true,
                'can_unlock' => false,
                'status' => 'open',
                'message' => 'Open for all'
            ];
        }

        $now = \Carbon\Carbon::now()->startOfDay();
        $joiningDate = \Carbon\Carbon::parse($joiningDateRaw)->startOfDay();
        $lockDate = $joiningDate->copy()->addDays(3);
        $gmExpiryDate = $lockDate->copy()->addDays(5);

        $user = \Illuminate\Support\Facades\Auth::user();
        $userRole = strtolower($user->role ?? '');
        $isAdmin = in_array($userRole, ['admin', 'superadmin']);
        $isGM = ($userRole === 'general_manager');

        // If already unlocked
        if ($this->is_registration_unlocked == 1) {
            $unlockedByName = $this->unlockedByUser->name ?? 'Admin/GM';
            return [
                'is_locked' => false,
                'is_unlocked' => true,
                'can_submit' => true,
                'can_unlock' => false,
                'status' => 'unlocked',
                'unlocked_by_name' => $unlockedByName,
                'unlocked_at' => $this->registration_unlocked_at,
                'message' => 'Unlocked by ' . $unlockedByName
            ];
        }

        // Within 3 days of joining date -> Open
        if ($now->lte($lockDate)) {
            $daysLeft = $now->diffInDays($lockDate, false);
            return [
                'is_locked' => false,
                'is_unlocked' => false,
                'can_submit' => true,
                'can_unlock' => false,
                'status' => 'open',
                'days_left' => max(0, (int) $daysLeft),
                'message' => 'Open (' . max(0, (int) $daysLeft) . ' days left)'
            ];
        }

        // After 3 days -> Locked!
        $canUnlock = false;
        $unlockPermissionMessage = '';

        if ($isAdmin) {
            $canUnlock = true;
            $unlockPermissionMessage = 'Locked (>3 days). Admin can unlock anytime.';
        } elseif ($isGM) {
            if ($now->lte($gmExpiryDate)) {
                $gmDaysLeft = $now->diffInDays($gmExpiryDate, false);
                $canUnlock = true;
                $unlockPermissionMessage = 'Locked (>3 days). GM can unlock (' . max(0, (int) $gmDaysLeft) . ' days left).';
            } else {
                $canUnlock = false;
                $unlockPermissionMessage = 'Locked for more than 5 days. Only Admin can unlock now.';
            }
        } else {
            $canUnlock = false;
            $unlockPermissionMessage = 'Locked (>3 days). Contact General Manager or Admin to unlock.';
        }

        return [
            'is_locked' => true,
            'is_unlocked' => false,
            'can_submit' => false,
            'can_unlock' => $canUnlock,
            'status' => 'locked',
            'lock_date' => $lockDate->format('d M, Y'),
            'gm_expiry_date' => $gmExpiryDate->format('d M, Y'),
            'message' => $unlockPermissionMessage
        ];
    }


    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function position_owner()
    {
        return $this->belongsTo(User::class, 'owner');
    }
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }


    public function ownerUser()
    {
        return $this->belongsTo(User::class, 'owner');
    }


    public function pco()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function getSmscandidate()
    {
        return $this->hasOne(Candidate::class, 'id', 'candidate_id');
    }

    public function pipelineRemarks()
    {
        return $this->hasMany(PipelineRemark::class, 'pipeline_id');
    }

    public function latestInterviewReminder()
    {
        // Canceled rows belong to an interview time that was changed
        return $this->hasOne(WiraInterviewReminder::class, 'pipeline_id')->ofMany(['id' => 'max'], function ($q) {
            $q->where('status', '!=', 'canceled');
        });
    }
    // public function company(){
    //     return $this->belongsTo(Client::class, 'id');
    // }

}

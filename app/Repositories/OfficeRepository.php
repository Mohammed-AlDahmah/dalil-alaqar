<?php

namespace App\Repositories;

use App\Models\Office;
use App\Repositories\Eloquent\BaseRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class OfficeRepository extends BaseRepository
{
    public function __construct(Office $model)
    {
        parent::__construct($model);
    }

    public function create(array $data)
    {
        // توليد slug تلقائياً من الاسم
        if (!isset($data['slug']) && isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // معالجة رفع الشعار
        if (isset($data['logo']) && $data['logo'] instanceof \Illuminate\Http\UploadedFile) {
            $data['logo'] = $data['logo']->store('offices/logos', 'public');
        }

        return parent::create($data);
    }

    public function update($id, array $data)
    {
        $office = $this->findOrFail($id);

        // تحديث slug إذا تم تغيير الاسم
        if (isset($data['name']) && !isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // معالجة رفع الشعار الجديد
        if (isset($data['logo']) && $data['logo'] instanceof \Illuminate\Http\UploadedFile) {
            // حذف الشعار القديم
            if ($office->logo && Storage::disk('public')->exists($office->logo)) {
                Storage::disk('public')->delete($office->logo);
            }
            
            // رفع الشعار الجديد
            $data['logo'] = $data['logo']->store('offices/logos', 'public');
        }

        return parent::update($id, $data);
    }

    public function verify($id)
    {
        $office = $this->findOrFail($id);
        $office->update([
            'is_verified' => true,
            'verification_date' => now(),
        ]);
        return $office;
    }

    public function unverify($id)
    {
        $office = $this->findOrFail($id);
        $office->update([
            'is_verified' => false,
            'verification_date' => null,
        ]);
        return $office;
    }

    public function changeStatus($id, string $status)
    {
        $office = $this->findOrFail($id);
        $office->update(['status' => $status]);
        return $office;
    }
}

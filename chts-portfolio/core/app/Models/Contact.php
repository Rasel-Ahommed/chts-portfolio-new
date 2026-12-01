<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    public function statusBadge(): Attribute
    {
        return new Attribute(
            get: fn () => $this->badgeData(),
        );
    }

    public function badgeData()
    {
        if ($this->status == Status::CONTACT_REPLIED) {
            return '<span class="badge bg-label-success">' . trans('Replied') . '</span>';
        }

        if ($this->status == Status::CONTACT_READ) {
            return '<span class="badge bg-label-info">' . trans('Read') . '</span>';
        }

        return '<span class="badge bg-label-warning">' . trans('Unread') . '</span>';
    }

    public function scopeUnread($query)
    {
        return $query->where('status', Status::CONTACT_UNREAD);
    }

    public function scopeRead($query)
    {
        return $query->where('status', Status::CONTACT_READ);
    }

    public function scopeReplied($query)
    {
        return $query->where('status', Status::CONTACT_REPLIED);
    }
}

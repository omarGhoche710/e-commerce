<?php

namespace App\Models;

use File;
use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    protected $table = 'general_settings';
    public function checkLogo()
    {
        if ($this->site_logo && File::exists(public_path('settings/general-settings/' . $this->site_logo))) {
            return "<a href='" . asset('settings/general-settings/' . $this->site_logo) . "'>
                        <img src='" . asset('settings/general-settings/' . $this->site_logo) . "' alt='Product Image' width='60'>
                    </a>";
            ;
        } else {
            return "<span class='text-muted'>No Logo</span>";
        }
    }

    public function checkLogo2()
    {
        if ($this->site_logo && File::exists(public_path('settings/general-settings/' . $this->site_logo))) {
            return
                "<img src='" . asset('settings/general-settings/' . $this->site_logo) . "' alt='Site Logo' width='120'>"
            ;
        } else {
            return "";
        }
    }

}

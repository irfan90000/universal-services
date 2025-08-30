<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Customer extends Model
{
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'id',
        'title',
        'first_name',
        'middle_name',
        'surname',
        'house_no',
        'address1',
        'address2',
        'town',
        'county',
        'post_code',
        'home_no',
        'mobile_no',
        'work_no',
        'email_address',
        'license',
        'passport',
        'id_card',
        'bill',
        'excellent',
        'good',
        'bad',
        'hafiz',
        'ria',
        'image_path1',
        'image_path2',
        'image_path3',
        'image_path4',
        'dob',
        'notes',
    ];

    protected $appends = [
        'documents_exists',
        'address_exists',
        'rating',
        'previous_address_exists',
    ];

    /**
     * @return bool
     */
    public function getDocumentsExistsAttribute()
    {
        if ($this->image_path1 != null || $this->image_path2 != null || $this->image_path3 != null || $this->image_path4 != null) {

            $this->image_path2 = $this->image_path2 ? $this->getImageUrl($this->image_path2) : $this->image_path2;
            $this->image_path3 = $this->image_path3 ? $this->getImageUrl($this->image_path3) : $this->image_path3;
            $this->image_path4 = $this->image_path4 ? $this->getImageUrl($this->image_path4) : $this->image_path4;
            return true;
        }
        return false;
    }

    /**
     * @return bool
     */
    public function getAddressExistsAttribute()
    {
        if ($this->house_no != null || $this->address1 != null || $this->address2 != null || $this->town != null || $this->county != null || $this->post_code != null) {
            return true;
        }
        return false;
    }

    /**
     * @return bool
     */
    public function getImagePath1Attribute()
    {
        return $this->attributes['image_path1'] ? $this->getImageUrl($this->attributes['image_path1']) : $this->attributes['image_path1'];
    }

    /**
     * @return bool
     */
    public function getImagePath2Attribute()
    {
        return $this->attributes['image_path2'] ? $this->getImageUrl($this->attributes['image_path2']) : $this->attributes['image_path2'];
    }

    /**
     * @return bool
     */
    public function getImagePath3Attribute()
    {
        return $this->attributes['image_path3'] ? $this->getImageUrl($this->attributes['image_path3']) : $this->attributes['image_path3'];
    }

    /**
     * @return bool
     */
    public function getImagePath4Attribute()
    {
        return $this->attributes['image_path4'] ? $this->getImageUrl($this->attributes['image_path4']) : $this->attributes['image_path4'];
    }

    /**
     * @param $image
     * @return string
     */
    public function getImageUrl($image)
    {
        if (strstr($image, 'I.D')) {
            $path = explode('\\', substr(strstr($image, 'I.D'), 4));
            return 'https://universal-space.ams3.digitaloceanspaces.com/customers/' . implode('/', $path);
        } else {
            return 'https://universal-space.ams3.digitaloceanspaces.com/' . $image;
        }
    }

    /**
     * @return string
     */
    public function getRatingAttribute()
    {
        $status = '';
        if ($this->excellent) {
            $status = 'Excellent';
        } elseif ($this->good) {
            $status = 'Good';
        } elseif ($this->bad) {
            $status = 'Bad';
        }

        return $status;
    }

    /**
     * @return bool
     */
    public function getPreviousAddressExistsAttribute()
    {
        if ($this->previousCustomer()->count() > 0) {
            return true;
        }
        return false;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function previousCustomer()
    {
        return $this->hasMany(PreviousCustDetail::class, 'customer_id');
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */

    public function transactions()
    {
        return $this->hasMany(MoneyTransfer::class, 'customer_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'customer_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cheques()
    {
        return $this->hasMany(Cheque::class, 'cust_id');
    }

    public function routeNotificationForMail()
    {
        return $this->email_address;
    }
}

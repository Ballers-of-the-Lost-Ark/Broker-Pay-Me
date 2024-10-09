<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Search;

/**
 * 
 *
 * @property int $id
 * @property string $legal_name
 * @property string|null $dba_name
 * @property int $mc
 * @property string|null $business_address
 * @property string|null $business_tel_and_fax
 * @property string|null $mail_address
 * @property string|null $mail_tel_and_fax
 * @property int $undeliverable_mail
 * @property int $is_broker
 * @property int $is_common_carrier
 * @property int $is_contract_carrier
 * @property int $pending_cancellation
 * @property string|null $insurance_name
 * @property string|null $policy_number
 * @property int|null $coverage_amount
 * @property string|null $effective_date
 * @property string|null $cancellation_date
 * @property string|null $attention
 * @property string|null $insurance_address
 * @property string|null $phone
 * @property string|null $fax
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\BrokerFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Broker newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Broker newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Broker query()
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereAttention($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereBusinessAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereBusinessTelAndFax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereCancellationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereCoverageAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereDbaName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereEffectiveDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereFax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereInsuranceAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereInsuranceName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereIsBroker($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereIsCommonCarrier($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereIsContractCarrier($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereLegalName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereMailAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereMailTelAndFax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereMc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker wherePendingCancellation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker wherePolicyNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereUndeliverableMail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Broker whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Broker extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function getRouteKeyName()
    {
        return 'slug';  // Use 'slug' for route model binding
    }
    
    /**
     * Get all of the searches for the Broker
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function searches()
    {
        return $this->hasMany(Search::class);
    }
}

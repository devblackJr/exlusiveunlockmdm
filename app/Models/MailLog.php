<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MailLog
 * 
 * @property string $id
 * @property string|null $mailer
 * @property string|null $subject
 * @property array|null $from
 * @property array|null $to
 * @property array|null $cc
 * @property array|null $bcc
 * @property array|null $reply_to
 * @property array|null $headers
 * @property string $status
 * @property string|null $html_body
 * @property string|null $text_body
 * @property array|null $attachments
 * @property string|null $provider_message_id
 * @property array|null $metadata
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class MailLog extends Model
{
	protected $table = 'mail_logs';
	public $incrementing = false;

	protected $casts = [
		'from' => 'json',
		'to' => 'json',
		'cc' => 'json',
		'bcc' => 'json',
		'reply_to' => 'json',
		'headers' => 'json',
		'attachments' => 'json',
		'metadata' => 'json'
	];

	protected $fillable = [
		'mailer',
		'subject',
		'from',
		'to',
		'cc',
		'bcc',
		'reply_to',
		'headers',
		'status',
		'html_body',
		'text_body',
		'attachments',
		'provider_message_id',
		'metadata'
	];
}

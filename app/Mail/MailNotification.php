<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MailNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $post_type = $this->order['post_type'];

        $site_name = get_translate(get_option('site_name'));
        $subject =  sprintf(__('[%s] %s Booking Request'), $site_name, ucfirst($post_type));
        $user_admin = get_user_data(get_option('admin_user'));
        $email_from = get_option('email_username', $user_admin['email']);

        return $this->subject($subject)->from($email_from, $site_name)->view('Frontend::emails.customer'.'.'. $post_type .'-order', [
            'user_id' => $this->order['buyer'],
            'order' => $this->order,
        ]);
    }
}

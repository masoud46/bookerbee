<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordEmail extends Mailable {
	use Queueable, SerializesModels;

	public $firstname;
	public $email;
	public $token;
	public $timeout;

	/**
	 * Create a new message instance.
	 */
	public function __construct(String $firstname, String $email, String $token, int $timeout) {
		$this->firstname = $firstname;
		$this->email = $email;
		$this->token = $token;
		$this->timeout = $timeout;
	}

	/**
	 * Get the message envelope.
	 */
	public function envelope(): Envelope {
		$subject = __("Reset Password");

		return new Envelope(
			subject: $subject,
		);
	}

	/**
	 * Get the message content definition.
	 */
	public function content(): Content {
		$markdown = 'emails.reset-password';

		return new Content(
			markdown: $markdown,
		);
	}

	/**
	 * Get the attachments for the message.
	 *
	 * @return array<int, \Illuminate\Mail\Mailables\Attachment>
	 */
	public function attachments(): array {
		return [];
	}
}

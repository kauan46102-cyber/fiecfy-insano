<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\MessageConverter;

class TransporteMailtrapHttp extends AbstractTransport
{
    public function __construct(
        protected string $token,
        protected string $endpoint = 'https://send.api.mailtrap.io/api/send',
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $mensagem): void
    {
        $email = MessageConverter::toEmail($mensagem->getOriginalMessage());
        $envelope = $mensagem->getEnvelope();

        $corpo = [
            'from' => $this->formatarEndereco($envelope->getSender()),
            'to' => $this->formatarLista($this->destinatarios($email, $envelope)),
            'subject' => (string) $email->getSubject(),
        ];

        if ($email->getHtmlBody() !== null) {
            $corpo['html'] = $email->getHtmlBody();
        }

        if ($email->getTextBody() !== null) {
            $corpo['text'] = $email->getTextBody();
        }

        if ($email->getCc()) {
            $corpo['cc'] = $this->formatarLista($email->getCc());
        }

        if ($email->getBcc()) {
            $corpo['bcc'] = $this->formatarLista($email->getBcc());
        }

        $resposta = Http::withToken($this->token)
            ->acceptJson()
            ->asJson()
            ->post($this->endpoint, $corpo);

        if ($resposta->failed()) {
            throw new TransportException(sprintf(
                'Falha no envio pela API do Mailtrap. Status %s: %s',
                $resposta->status(),
                $resposta->body()
            ));
        }

        $identificador = $resposta->json('message_ids.0');

        if (is_string($identificador) && $identificador !== '') {
            $email->getHeaders()->addTextHeader('X-Mailtrap-Message-Id', $identificador);
        }
    }

    protected function destinatarios(Email $email, Envelope $envelope): array
    {
        return array_values(array_filter(
            $envelope->getRecipients(),
            fn (Address $endereco) => ! in_array($endereco, array_merge($email->getCc(), $email->getBcc()), true)
        ));
    }

    protected function formatarLista(array $enderecos): array
    {
        return array_map(fn (Address $endereco) => $this->formatarEndereco($endereco), $enderecos);
    }

    protected function formatarEndereco(Address $endereco): array
    {
        $item = ['email' => $endereco->getAddress()];

        if ($endereco->getName() !== '') {
            $item['name'] = $endereco->getName();
        }

        return $item;
    }

    public function __toString(): string
    {
        return 'mailtrap-http';
    }
}

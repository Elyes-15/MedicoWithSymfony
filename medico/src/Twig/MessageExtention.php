<?php

namespace App\Twig;

use App\Repository\MessageRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class MessageExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(
        private MessageRepository $messageRepository,
        private Security $security
    ) {}

    public function getGlobals(): array
    {
        $user = $this->security->getUser();
        $unreadMessagesCount = 0;

        if ($user) {
            $unreadMessagesCount = $this->messageRepository->countUnread($user);
        }

        return [
            'unreadMessagesCount' => $unreadMessagesCount,
        ];
    }
}

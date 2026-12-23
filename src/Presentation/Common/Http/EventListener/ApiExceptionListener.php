<?php

declare(strict_types=1);

namespace App\Presentation\Common\Http\EventListener;

use App\Application\TourManagement\Exception\DuplicateInviteCodeException;
use App\Application\TourManagement\Exception\InvalidTourDataException;
use App\Application\TourManagement\Exception\TourCreationForbiddenException;
use App\Application\TourManagement\Exception\TourNotFoundException;
use App\Application\TourManagement\Exception\TripOrderNotFoundException;
use App\Application\Common\Exception\UserNotFoundException;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Validator\Exception\ValidationFailedException;

#[AsEventListener(event: KernelEvents::EXCEPTION)]
final readonly class ApiExceptionListener
{
    public function __invoke(ExceptionEvent $event): void
    {
        $request = $event->getRequest();
        if (!str_starts_with($request->getPathInfo(), '/api/')) {
            return;
        }

        $exception = $event->getThrowable();

        if ($exception instanceof HttpExceptionInterface) {
            $previous = $exception->getPrevious();
            if ($previous instanceof ValidationFailedException) {
                $violations = [];
                foreach ($previous->getViolations() as $violation) {
                    $violations[] = [
                        'field' => $violation->getPropertyPath(),
                        'message' => $violation->getMessage(),
                    ];
                }

                $event->setResponse(new JsonResponse([
                    'error' => 'Validation failed.',
                    'violations' => $violations,
                ], $exception->getStatusCode()));

                return;
            }

            $event->setResponse(new JsonResponse(
                ['error' => $exception->getMessage()],
                $exception->getStatusCode(),
                $exception->getHeaders(),
            ));

            return;
        }

        $statusCode = match (true) {
            $exception instanceof UserNotFoundException,
            $exception instanceof TourNotFoundException,
            $exception instanceof TripOrderNotFoundException => Response::HTTP_NOT_FOUND,
            $exception instanceof TourCreationForbiddenException => Response::HTTP_FORBIDDEN,
            $exception instanceof DuplicateInviteCodeException => Response::HTTP_CONFLICT,
            $exception instanceof InvalidTourDataException => Response::HTTP_UNPROCESSABLE_ENTITY,
            default => null,
        };

        if ($statusCode === null) {
            return;
        }

        $event->setResponse(new JsonResponse(['error' => $exception->getMessage()], $statusCode));
    }
}

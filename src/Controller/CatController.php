<?php
namespace App\Controller;

use App\Exception\NotFoundException;
use App\Model\Cat;
use App\Service\Router;
use App\Service\Templating;

class CatController
{
    public function indexAction(Templating $templating, Router $router): ?string
    {
        $posts = Cat::findAll();
        $html = $templating->render('cat/index.html.php', [
            'posts' => $posts,
            'router' => $router,
        ]);
        return $html;
    }

    public function createAction(?array $requestCat, Templating $templating, Router $router): ?string
    {
        if ($requestCat) {
            $post = Cat::fromArray($requestCat);
            // @todo missing validation
            $post->save();

            $path = $router->generatePath('cat-index');
            $router->redirect($path);
            return null;
        } else {
            $post = new Cat();
        }

        $html = $templating->render('cat/create.html.php', [
            'post' => $post,
            'router' => $router,
        ]);
        return $html;
    }

    public function editAction(int $postId, ?array $requestCat, Templating $templating, Router $router): ?string
    {
        $post = Cat::find($postId);
        if (! $post) {
            throw new NotFoundException("Missing cat with id $postId");
        }

        if ($requestCat) {
            $post->fill($requestCat);
            // @todo missing validation
            $post->save();

            $path = $router->generatePath('cat-index');
            $router->redirect($path);
            return null;
        }

        $html = $templating->render('cat/edit.html.php', [
            'post' => $post,
            'router' => $router,
        ]);
        return $html;
    }

    public function showAction(int $postId, Templating $templating, Router $router): ?string
    {
        $post = Cat::find($postId);
        if (! $post) {
            throw new NotFoundException("Missing cat with id $postId");
        }

        $html = $templating->render('cat/show.html.php', [
            'post' => $post,
            'router' => $router,
        ]);
        return $html;
    }

    public function deleteAction(int $postId, Router $router): ?string
    {
        $post = Cat::find($postId);
        if (! $post) {
            throw new NotFoundException("Missing cat with id $postId");
        }

        $post->delete();
        $path = $router->generatePath('cat-index');
        $router->redirect($path);
        return null;
    }
}

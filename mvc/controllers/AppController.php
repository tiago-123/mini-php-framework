<?php

declare(strict_types=1);

namespace controllers;

use core\Controller;
use core\Session;
use models\Post;
use models\User;

class AppController extends Controller
{
    public function timeline(): void
    {
        Session::confirmAuthentication();

        $currentPage = (int) ($_GET['page'] ?? 1);

        $user = new User();
        $user->set('id', $_SESSION['user_id'] ?? 0);
        $userData = (object) array(
            $user->getUserInfo(),
            $user->getUserPostsTotal(),
            $user->getTotalFollowers(),
            $user->getTotalFollowings()
        );

        $posts = new Post();
        $posts->set('userID', $_SESSION['user_id'] ?? 0);
        $postData = $posts->getPostsForTimeline($currentPage);

        $this->render([
            'page' => 'timeline',
            'userData' => $userData,
            'postData' => $postData
        ]);
    }

    public function publish()
    {
        Session::confirmAuthentication();

        if (empty($_POST)) {
            header('Location: /timeline');
        }

        $user = new User();
        $user->set('id', $_SESSION['user_id'] ?? 0);
        $userData = (object) array(
            $user->getUserInfo(),
            $user->getUserPostsTotal(),
            $user->getTotalFollowers(),
            $user->getTotalFollowings()
        );

        $newPost = new Post();
        $newPost->set('post', $_POST['post'] ?? '');
        $newPost->set('userId', $_SESSION['user_id'] ?? null);

        if ($newPost->validate()?->save()) {
            header('Location: /timeline');
        } else {
            $this->render([
                'page' => 'timeline',
                'userData' => $userData,
                'formData' => $newPost
            ]);
        }
    }

    public function search()
    {
        Session::confirmAuthentication();

        $user = new User();
        $user->set('id', $_SESSION['user_id'] ?? 0);
        $userData = (object) array(
            $user->getUserInfo(),
            $user->getUserPostsTotal(),
            $user->getTotalFollowers(),
            $user->getTotalFollowings()
        );

        if (!empty($_POST)) {

            $user->set('searchTerm', $_POST['searchTerm'] ?? '');

            $searchResult = $user->validateSearchInput()?->findUserByName();

            if ($searchResult) {
                $this->render([
                    'page' => 'search',
                    'userData' => $userData,
                    'searchResult' => $searchResult
                ]);
            } else {
                $this->render([
                    'page' => 'search',
                    'userData' => $userData,
                    'formData' => $user
                ]);
            }
        }

        $this->render([
            'page' => 'search',
            'userData' => $userData
        ]);
    }

    public function action()
    {
        Session::confirmAuthentication();

        if (!empty($_GET)) {
            $action = $_GET['action'] ?? '';
            $followingUserID = (int) $_GET['user_id'] ?? 0;

            $user = new User();
            $user->set('id', $_SESSION['user_id'] ?? 0);

            if ($action === 'follow') {
                $user->follow($followingUserID);
            } elseif ($action === 'unfollow') {
                $user->unfollow($followingUserID);
            }

            header('Location: /search');
        }
    }

    public function deletePost()
    {
        if (!empty($_POST['remove'])) {

            $postID = (int) $_POST['remove'] ?? 0;

            $user = new User();
            $user->set('id', $_SESSION['user_id'] ?? 0);

            $user->deletePost($postID);

            header('Location: /timeline');
        }
    }
}

<?php
$currentUser = $this->request
    ->getAttribute('identity')
    ?->getOriginalData();

$isAdmin = $currentUser?->role === 'Admin';
?>

<div class="row">

    <aside class="column">

        <div class="side-nav">

            <h4 class="heading">
                <?php echo __('Actions'); ?>
            </h4>

            <?php echo $this->Html->link(
                __('Articles'),
                ['controller' => 'Articles', 'action' => 'index'],
                ['class' => 'side-nav-item']
            ); ?>

            <?php echo $this->Html->link(
                __('Edit Profile'),
                ['action' => 'edit', $user->id],
                ['class' => 'side-nav-item']
            ); ?>

            <?php if ($isAdmin) { ?>

                <?php echo $this->Form->postLink(
                    __('Delete User'),
                    ['action' => 'delete', $user->id],
                    [
                        'confirm' => __(
                            'Are you sure you want to delete # {0}?',
                            $user->id
                        ),
                        'class' => 'side-nav-item',
                    ]
                ); ?>

                <?php echo $this->Html->link(
                    __('List Users'),
                    ['action' => 'index'],
                    ['class' => 'side-nav-item']
                ); ?>

                <?php echo $this->Html->link(
                    __('New User'),
                    ['action' => 'add'],
                    ['class' => 'side-nav-item']
                ); ?>

            <?php } ?>

            <?php echo $this->Form->postLink(
                __('Logout'),
                ['controller' => 'Users', 'action' => 'logout'],
                [
                    'confirm' => __('Are you sure you want to logout?'),
                    'class' => 'side-nav-item',
                ]
            ); ?>

        </div>

    </aside>

    <div class="column column-80">

        <div class="users view content">

            <h2>
                <?php echo h($user->email); ?>
            </h2>

            <p>
                <strong>Role:</strong>
                <?php echo h($user->role ?? 'User'); ?>
            </p>

            <table>

                <tr>
                    <th><?php echo __('Email'); ?></th>
                    <td><?php echo h($user->email); ?></td>
                </tr>

                <tr>
                    <th><?php echo __('Role'); ?></th>
                    <td><?php echo h($user->role); ?></td>
                </tr>

                <tr>
                    <th><?php echo __('Id'); ?></th>
                    <td><?php echo $this->Number->format($user->id); ?></td>
                </tr>

                <tr>
                    <th><?php echo __('Created'); ?></th>
                    <td><?php echo h($user->created); ?></td>
                </tr>

                <tr>
                    <th><?php echo __('Modified'); ?></th>
                    <td><?php echo h($user->modified); ?></td>
                </tr>

            </table>

            <div class="related">

                <h4>
                    <?php echo __('Related Articles'); ?>
                </h4>

                <?php if (!empty($user->articles)) { ?>

                    <div class="table-responsive">

                        <table>

                            <tr>
                                <th><?php echo __('Title'); ?></th>
                                <th><?php echo __('Published'); ?></th>
                                <th><?php echo __('Created'); ?></th>
                                <th class="actions">
                                    <?php echo __('Actions'); ?>
                                </th>
                            </tr>

                            <?php foreach ($user->articles as $article) { ?>

                                <tr>

                                    <td>
                                        <?php echo h($article->title); ?>
                                    </td>

                                    <td>
                                        <?php echo h($article->published); ?>
                                    </td>

                                    <td>
                                        <?php echo h($article->created); ?>
                                    </td>

                                    <td class="actions">

                                        <?php echo $this->Html->link(
                                            __('View'),
                                            [
                                                'controller' => 'Articles',
                                                'action' => 'view',
                                                $article->slug,
                                            ]
                                        ); ?>

                                        <?php echo $this->Html->link(
                                            __('Edit'),
                                            [
                                                'controller' => 'Articles',
                                                'action' => 'edit',
                                                $article->slug,
                                            ]
                                        ); ?>

                                        <?php
                                        if (
                                            $article->user_id === $currentUser?->id
                                            || in_array(
                                                $currentUser?->role,
                                                ['Admin', 'Publisher']
                                            )
                                        ) {
                                            ?>

                                            <?php echo $this->Form->postLink(
                                                __('Delete'),
                                                [
                                                    'controller' => 'Articles',
                                                    'action' => 'delete',
                                                    $article->slug,
                                                ],
                                                [
                                                    'confirm' => __(
                                                        'Are you sure you want to delete # {0}?',
                                                        $article->id
                                                    ),
                                                ]
                                            ); ?>

                                        <?php } ?>

                                    </td>

                                </tr>

                            <?php } ?>

                        </table>

                    </div>

                <?php } else { ?>

                    <p>
                        <?php echo __('No articles found.'); ?>
                    </p>

                <?php } ?>

            </div>

        </div>

    </div>

</div>
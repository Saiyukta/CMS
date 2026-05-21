
<h1>
    Articles tagged with
  <?php echo $this->Text->toList(
      collection($article->tags ?? [])
          ->extract('title')
          ->toList()
  );
  ?>
</h1>

<section>
<h1><?php echo h($article->title); ?></h1>

<p><?php echo h($article->body); ?></p>
    <article>
       
        <h4>
            <?php echo $this->Html->link(
                $article->title,
                ['controller' => 'Articles', 'action' => 'view', $article->slug],
            ); ?>
        </h4>

        <span>
            <?php echo h($article->created); ?>
        </span>

    </article>

   <p>
    <b>Tags:</b>

    <?php
    echo h(
        implode(
            ', ',
            collection($article->tags)->extract('title')->toList()
        )
    );
  ?>
</p>
</section>
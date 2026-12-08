<?php
$pageTitle = 'Matt The Dev - What I\'m Reading';
$activePage = 'reading';
$bodyClass = 'flex flex-col min-h-screen font-instrument text-white';

require __DIR__ . '/includes/head.php';
?>

    <?php // Footer - flex-1 used in conjunction with body flex to push content downward ?>
    <?php // footer must be under this div ?>
    <div class="flex-1">

    <?php require __DIR__ . '/includes/header.php'; ?>
      
      <section class="flex flex-col max-w-4xl mx-auto mt-10 px-5">

        <h1 class="sr-only">What I'm reading</h1>
           
              <div class="flex flex-col mt-4 m-auto pb-17">
                  
                  <div>
                    <h2 class="font-normal text-xl text-xlight-purple hover:text-white tracking-wider">
                      <a href="https://abraham-hicks.com/the-art-of-allowing-book/" target="_blank" rel="noopener noreferrer">
                      The Art of Allowing
                      <span class="material-symbols-outlined text-white relative top-1 text-xl!">
                        call_made
                      </span>
                      </a>
                    </h2>

                    <p class="text-sm mt-2 pb-4 tracking-wider">Nov 28, 2026</p>
                  
                  </div>
                  
                  <div>
                    <p class="text-base max-w-lg border-l border-solid border-xlight-purple pl-5 ml-5 leading-10 tracking-wider">
                      <i>
                        Humanity is vast, but the subjects that occupy people’s attention are surprisingly few. Across cultures and generations, people return to the same essential questions, and in their first new book in over a decade, Esther and Jerry Hicks present new Teachings of Abraham to help answer them.
                      </i>
                    </p>
                  </div>
              
                  <p class="text-base mt-10 max-w-lg leading-10 tracking-wider">
                   I'm really looking forward to reading this book on Dec 8th. It's a self-help read by #1 New York Times best-selling authors, Esther and Jerry Hicks. It follows in a series of books that focus on the Law of Attraction. This one reminds us that we get what we think about and how to tune into your desires. I'll update this passage once I've finished the book! 
                  </p>
                  
                  <div class="flex flex-row gap-2 justify-end items-center mt-5">
                     <a href="https://abraham-hicks.com/the-art-of-allowing-book/" aria-label="Read more: The Art of Allowing" target="_blank" rel="noopener noreferrer" class="flex text-xlight-purple hover:text-white gap-1 tracking-wider">Read more 
                    <span class="material-symbols-outlined text-white text-xl!">
                        call_made
                    </span> 
                  </a>
                  </div>
              </div>
      </section>

  </div>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class UpdateBookCovers extends Command
{
    protected $signature = 'books:update-covers';
    protected $description = 'Update book covers from Open Library with correct ISBNs';

    public function handle(): int
    {
        $books = Book::whereNotNull('isbn')->get();
        $count = 0;

        $this->info("Updating covers for {$books->count()} books...");

        $bar = $this->output->createProgressBar($books->count());
        $bar->start();

        foreach ($books as $book) {
            $coverUrl = $this->findCover($book);
            
            if ($coverUrl && $coverUrl !== $book->image) {
                $book->image = $coverUrl;
                $book->save();
                $count++;
            }
            
            $bar->advance();
            usleep(50000);
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Done! Updated {$count} covers.");

        return Command::SUCCESS;
    }

    private function findCover(Book $book): ?string
    {
        $title = $book->title;
        $author = $book->author->name ?? '';

        try {
            $response = Http::timeout(10)->get("https://openlibrary.org/search.json", [
                'title' => $title,
                'author' => $author,
                'limit' => 1,
            ]);

            if ($response->successful() && isset($response['docs'][0])) {
                $doc = $response['docs'][0];
                
                if (isset($doc['cover_i'])) {
                    return "https://covers.openlibrary.org/b/id/{$doc['cover_i']}-L.jpg";
                }
                
                if (isset($doc['isbn'][0])) {
                    $isbn = $doc['isbn'][0];
                    return "https://covers.openlibrary.org/b/isbn/{$isbn}-L.jpg";
                }
            }
        } catch (\Exception $e) {
            // Continue silently
        }

        $query = urlencode($title . ' ' . $author);
        return "https://covers.openlibrary.org/b/search/title/{$query}-L.jpg";
    }
}

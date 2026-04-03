<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Author;
use App\Models\Book;
use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PublicDomainBooksSeeder extends Seeder
{
    public function run(): void
    {
        // Create or get categories
        $categoriesData = [
            ['name' => 'Classic Literature', 'slug' => 'classic-literature', 'description' => 'Timeless masterpieces of literature that have stood the test of time'],
            ['name' => 'Mystery & Detective', 'slug' => 'mystery-detective', 'description' => 'Intriguing mysteries, detective stories, and crime fiction'],
            ['name' => 'Science Fiction', 'slug' => 'science-fiction', 'description' => 'Futuristic tales, speculative fiction, and technological wonders'],
            ['name' => 'Fantasy', 'slug' => 'fantasy', 'description' => 'Magical realms, mythical creatures, and fantastical adventures'],
            ['name' => 'Romance', 'slug' => 'romance', 'description' => 'Love stories and tales of the heart'],
            ['name' => 'Adventure', 'slug' => 'adventure', 'description' => 'Thrilling journeys and exciting expeditions'],
            ['name' => 'Philosophy', 'slug' => 'philosophy', 'description' => 'Profound thoughts on existence, ethics, and meaning'],
            ['name' => 'Poetry', 'slug' => 'poetry', 'description' => 'Verse and lyrical expressions of emotion'],
            ['name' => 'Horror', 'slug' => 'horror', 'description' => 'Tales of terror, suspense, and the supernatural'],
            ['name' => 'Children\'s Literature', 'slug' => 'childrens-literature', 'description' => 'Stories for young readers'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::firstOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        // Create or get authors
        $authorsData = [
            ['name' => 'William Shakespeare', 'slug' => 'william-shakespeare', 'bio' => 'English playwright and poet, widely regarded as the greatest writer in the English language.'],
            ['name' => 'Jane Austen', 'slug' => 'jane-austen', 'bio' => 'English novelist known for her romantic fiction, particularly those focusing on class, marriage, and personal growth.'],
            ['name' => 'Charles Dickens', 'slug' => 'charles-dickens', 'bio' => 'English writer and social critic, creator of some of the world\'s best-known fictional characters.'],
            ['name' => 'Oscar Wilde', 'slug' => 'oscar-wilde', 'bio' => 'Irish poet and playwright, known for his sharp wit and flamboyant style.'],
            ['name' => 'Emily Brontë', 'slug' => 'emily-bronte', 'bio' => 'English novelist and poet, best known for her only novel, Wuthering Heights.'],
            ['name' => 'Charlotte Brontë', 'slug' => 'charlotte-bronte', 'bio' => 'English novelist and poet, author of Jane Eyre.'],
            ['name' => 'Arthur Conan Doyle', 'slug' => 'arthur-conan-doyle', 'bio' => 'Scottish writer, creator of the detective Sherlock Holmes.'],
            ['name' => 'Jules Verne', 'slug' => 'jules-verne', 'bio' => 'French novelist, poet, and playwright known for adventure novels.'],
            ['name' => 'H.G. Wells', 'slug' => 'hg-wells', 'bio' => 'English writer, father of science fiction.'],
            ['name' => 'Mary Shelley', 'slug' => 'mary-shelley', 'bio' => 'English novelist, author of Frankenstein.'],
            ['name' => 'Edgar Allan Poe', 'slug' => 'edgar-allan-poe', 'bio' => 'American writer, poet, and literary critic, master of horror and mystery.'],
            ['name' => 'Lewis Carroll', 'slug' => 'lewis-carroll', 'bio' => 'English writer, mathematician, and photographer, author of Alice\'s Adventures in Wonderland.'],
            ['name' => 'Mark Twain', 'slug' => 'mark-twain', 'bio' => 'American writer and humorist, author of The Adventures of Tom Sawyer and Huckleberry Finn.'],
            ['name' => 'Herman Melville', 'slug' => 'herman-melville', 'bio' => 'American novelist and poet, author of Moby-Dick.'],
            ['name' => 'Fyodor Dostoevsky', 'slug' => 'fyodor-dostoevsky', 'bio' => 'Russian novelist and philosopher, exploring human psychology and morality.'],
            ['name' => 'Leo Tolstoy', 'slug' => 'leo-tolstoy', 'bio' => 'Russian writer, regarded as one of the greatest authors of all time.'],
            ['name' => 'Franz Kafka', 'slug' => 'franz-kafka', 'bio' => 'German-speaking Bohemian writer, master of surreal and existential fiction.'],
            ['name' => 'Robert Louis Stevenson', 'slug' => 'robert-louis-stevenson', 'bio' => 'Scottish novelist, poet, and travel writer, author of Treasure Island and Strange Case of Dr Jekyll and Mr Hyde.'],
            ['name' => 'Jonathan Swift', 'slug' => 'jonathan-swift', 'bio' => 'Irish/English satirist, poet, and cleric, author of Gulliver\'s Travels.'],
            ['name' => 'Alexandre Dumas', 'slug' => 'alexandre-dumas', 'bio' => 'French writer, author of The Count of Monte Cristo and The Three Musketeers.'],
            ['name' => 'Victor Hugo', 'slug' => 'victor-hugo', 'bio' => 'French Romantic writer, author of Les Misérables and The Hunchback of Notre-Dame.'],
            ['name' => 'Thomas Hardy', 'slug' => 'thomas-hardy', 'bio' => 'English novelist and poet, known for his powerful depictions of rural life.'],
            ['name' => 'Henry James', 'slug' => 'henry-james', 'bio' => 'American-British writer, known for his exploration of consciousness and perception.'],
            ['name' => 'Emily Dickinson', 'slug' => 'emily-dickinson', 'bio' => 'American poet, one of the most distinctive voices in American poetry.'],
            ['name' => 'Walt Whitman', 'slug' => 'walt-whitman', 'bio' => 'American poet, author of Leaves of Grass.'],
            ['name' => 'Rudyard Kipling', 'slug' => 'rudyard-kipling', 'bio' => 'English journalist, poet, and novelist, author of The Jungle Book.'],
            ['name' => 'Bram Stoker', 'slug' => 'bram-stoker', 'bio' => 'Irish author, creator of the vampire Count Dracula.'],
            ['name' => 'Anthony Hope', 'slug' => 'anthony-hope', 'bio' => 'English novelist, author of The Prisoner of Zenda.'],
            ['name' => 'George Eliot', 'slug' => 'george-eliot', 'bio' => 'English novelist, author of Middlemarch and Silas Marner.'],
            ['name' => 'Joseph Conrad', 'slug' => 'joseph-conrad', 'bio' => 'Polish-British novelist, author of Heart of Darkness.'],
            ['name' => 'Beatrix Potter', 'slug' => 'beatrix-potter', 'bio' => 'English children\'s book author and illustrator, famous for her animal stories.'],
        ];

        $authors = [];
        foreach ($authorsData as $auth) {
            $authors[$auth['slug']] = Author::firstOrCreate(
                ['slug' => $auth['slug']],
                $auth
            );
        }

        // Create books with Open Library covers
        $booksData = [
            // Shakespeare
            ['title' => 'Romeo and Juliet', 'slug' => 'romeo-and-juliet', 'category_slug' => 'classic-literature', 'author_slug' => 'william-shakespeare', 'price' => 12.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 200, 'description' => 'The tragic tale of two young star-crossed lovers whose deaths ultimately reconcile their feuding families. A masterpiece of love and tragedy.'],
            ['title' => 'Hamlet', 'slug' => 'hamlet', 'category_slug' => 'classic-literature', 'author_slug' => 'william-shakespeare', 'price' => 14.99, 'is_featured' => true, 'is_bestseller' => false, 'is_new' => false, 'pages' => 320, 'description' => 'The Prince of Denmark seeks revenge against his uncle who has murdered his father and taken the throne.'],
            ['title' => 'A Midsummer Night\'s Dream', 'slug' => 'midsummer-nights-dream', 'category_slug' => 'classic-literature', 'author_slug' => 'william-shakespeare', 'price' => 11.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => true, 'pages' => 180, 'description' => 'A whimsical comedy of love, magic, and mistaken identities set in an enchanted forest.'],
            ['title' => 'Macbeth', 'slug' => 'macbeth', 'category_slug' => 'classic-literature', 'author_slug' => 'william-shakespeare', 'price' => 13.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 240, 'description' => 'A dark tragedy of ambition and guilt, as a Scottish general prophecy-driven to murder and ruin.'],
            ['title' => 'The Tempest', 'slug' => 'the-tempest', 'category_slug' => 'classic-literature', 'author_slug' => 'william-shakespeare', 'price' => 12.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 220, 'description' => 'A tale of magic, betrayal, and forgiveness on a remote island.'],

            // Jane Austen
            ['title' => 'Pride and Prejudice', 'slug' => 'pride-and-prejudice', 'category_slug' => 'romance', 'author_slug' => 'jane-austen', 'price' => 14.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 350, 'description' => 'The witty courtship between Elizabeth Bennet and the proud Mr. Darcy. A beloved classic of romantic fiction.'],
            ['title' => 'Sense and Sensibility', 'slug' => 'sense-and-sensibility', 'category_slug' => 'romance', 'author_slug' => 'jane-austen', 'price' => 13.99, 'is_featured' => false, 'is_bestseller' => true, 'is_new' => false, 'pages' => 380, 'description' => 'The story of the Dashwood sisters as they navigate love, loss, and propriety in Georgian England.'],
            ['title' => 'Emma', 'slug' => 'emma', 'category_slug' => 'romance', 'author_slug' => 'jane-austen', 'price' => 14.99, 'is_featured' => true, 'is_bestseller' => false, 'is_new' => false, 'pages' => 450, 'description' => 'A matchmaking heroine learns that she cannot always see clearly into the hearts of others.'],
            ['title' => 'Persuasion', 'slug' => 'persuasion', 'category_slug' => 'romance', 'author_slug' => 'jane-austen', 'price' => 12.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => true, 'pages' => 280, 'description' => 'A tale of second chances at love when a former flame returns after years apart.'],
            ['title' => 'Mansfield Park', 'slug' => 'mansfield-park', 'category_slug' => 'romance', 'author_slug' => 'jane-austen', 'price' => 14.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 400, 'description' => 'The story of Fanny Price and her moral integrity against the backdrop of wealthy relatives.'],

            // Dickens
            ['title' => 'A Tale of Two Cities', 'slug' => 'tale-of-two-cities', 'category_slug' => 'classic-literature', 'author_slug' => 'charles-dickens', 'price' => 16.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 450, 'description' => 'A story of revolution, sacrifice, and resurrection set during the French Revolution.'],
            ['title' => 'Great Expectations', 'slug' => 'great-expectations', 'category_slug' => 'classic-literature', 'author_slug' => 'charles-dickens', 'price' => 15.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 480, 'description' => 'The journey of Pip from humble beginnings to becoming a gentleman.'],
            ['title' => 'Oliver Twist', 'slug' => 'oliver-twist', 'category_slug' => 'classic-literature', 'author_slug' => 'charles-dickens', 'price' => 14.99, 'is_featured' => false, 'is_bestseller' => true, 'is_new' => false, 'pages' => 520, 'description' => 'The harrowing adventures of an orphan in Victorian London.'],
            ['title' => 'David Copperfield', 'slug' => 'david-copperfield', 'category_slug' => 'classic-literature', 'author_slug' => 'charles-dickens', 'price' => 17.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 600, 'description' => 'A semi-autobiographical novel following the life of David Copperfield.'],
            ['title' => 'Hard Times', 'slug' => 'hard-times', 'category_slug' => 'classic-literature', 'author_slug' => 'charles-dickens', 'price' => 13.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 350, 'description' => 'A critique of industrialization and its effects on society and individuals.'],
            ['title' => 'Bleak House', 'slug' => 'bleak-house', 'category_slug' => 'classic-literature', 'author_slug' => 'charles-dickens', 'price' => 18.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 700, 'description' => 'A complex tale of inheritance and justice set in the English courts.'],
            ['title' => 'A Christmas Carol', 'slug' => 'christmas-carol', 'category_slug' => 'classic-literature', 'author_slug' => 'charles-dickens', 'price' => 9.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 100, 'description' => 'The heartwarming ghost story of Ebenezer Scrooge\'s transformation.'],

            // Brontë Sisters
            ['title' => 'Wuthering Heights', 'slug' => 'wuthering-heights', 'category_slug' => 'romance', 'author_slug' => 'emily-bronte', 'price' => 13.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 300, 'description' => 'The passionate and turbulent love story between Heathcliff and Catherine Earnshaw.'],
            ['title' => 'Jane Eyre', 'slug' => 'jane-eyre', 'category_slug' => 'romance', 'author_slug' => 'charlotte-bronte', 'price' => 14.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 420, 'description' => 'A determined woman\'s journey of independence, love, and moral conviction.'],
            ['title' => 'The Tenant of Wildfell Hall', 'slug' => 'tenant-wildfell-hall', 'category_slug' => 'romance', 'author_slug' => 'charlotte-bronte', 'price' => 14.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 380, 'description' => 'A woman\'s fight for independence and her son\'s welfare.'],

            // Sherlock Holmes
            ['title' => 'A Study in Scarlet', 'slug' => 'study-in-scarlet', 'category_slug' => 'mystery-detective', 'author_slug' => 'arthur-conan-doyle', 'price' => 11.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 250, 'description' => 'The first meeting between Sherlock Holmes and Dr. Watson, featuring a murder mystery.'],
            ['title' => 'The Hound of the Baskervilles', 'slug' => 'hound-baskervilles', 'category_slug' => 'mystery-detective', 'author_slug' => 'arthur-conan-doyle', 'price' => 12.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 280, 'description' => 'Holmes investigates a legendary spectral hound haunting the moors.'],
            ['title' => 'The Adventures of Sherlock Holmes', 'slug' => 'adventures-sherlock-holmes', 'category_slug' => 'mystery-detective', 'author_slug' => 'arthur-conan-doyle', 'price' => 14.99, 'is_featured' => true, 'is_bestseller' => false, 'is_new' => false, 'pages' => 350, 'description' => 'A collection of twelve short stories featuring the world\'s greatest detective.'],
            ['title' => 'The Memoirs of Sherlock Holmes', 'slug' => 'memoirs-sherlock-holmes', 'category_slug' => 'mystery-detective', 'author_slug' => 'arthur-conan-doyle', 'price' => 13.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 320, 'description' => 'Another collection of brilliant cases solved by the incomparable detective.'],

            // Science Fiction
            ['title' => 'Journey to the Center of the Earth', 'slug' => 'journey-center-earth', 'category_slug' => 'science-fiction', 'author_slug' => 'jules-verne', 'price' => 13.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 300, 'description' => 'An adventurous expedition into the volcanic depths of the Earth.'],
            ['title' => 'Twenty Thousand Leagues Under the Sea', 'slug' => 'twenty-thousand-leagues', 'category_slug' => 'science-fiction', 'author_slug' => 'jules-verne', 'price' => 14.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 400, 'description' => 'Captain Nemo and the mysterious Nautilus explore the ocean depths.'],
            ['title' => 'From the Earth to the Moon', 'slug' => 'earth-to-moon', 'category_slug' => 'science-fiction', 'author_slug' => 'jules-verne', 'price' => 12.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 280, 'description' => 'A bold project to launch humans to the moon using a giant cannon.'],
            ['title' => 'Around the World in Eighty Days', 'slug' => 'around-world-80-days', 'category_slug' => 'adventure', 'author_slug' => 'jules-verne', 'price' => 13.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 320, 'description' => 'Phileas Fogg wagers his fortune on an epic journey around the globe.'],
            ['title' => 'Five Weeks in a Balloon', 'slug' => 'five-weeks-balloon', 'category_slug' => 'science-fiction', 'author_slug' => 'jules-verne', 'price' => 11.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 260, 'description' => 'The first novel in the Voyages Extraordinaires series, an African balloon expedition.'],
            ['title' => 'The Time Machine', 'slug' => 'the-time-machine', 'category_slug' => 'science-fiction', 'author_slug' => 'hg-wells', 'price' => 12.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 140, 'description' => 'A visionary journey to the year 802,701 and the dark future of humanity.'],
            ['title' => 'The War of the Worlds', 'slug' => 'war-of-the-worlds', 'category_slug' => 'science-fiction', 'author_slug' => 'hg-wells', 'price' => 13.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 220, 'description' => 'Martians invade Earth in this groundbreaking alien invasion story.'],
            ['title' => 'The Invisible Man', 'slug' => 'the-invisible-man', 'category_slug' => 'science-fiction', 'author_slug' => 'hg-wells', 'price' => 11.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 180, 'description' => 'A scientist discovers the secret of invisibility with terrifying consequences.'],
            ['title' => 'Frankenstein', 'slug' => 'frankenstein', 'category_slug' => 'horror', 'author_slug' => 'mary-shelley', 'price' => 13.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 280, 'description' => 'A scientist creates a living being and must face the consequences. The original science fiction horror novel.'],
            ['title' => 'The Island of Doctor Moreau', 'slug' => 'island-doctor-moreau', 'category_slug' => 'science-fiction', 'author_slug' => 'hg-wells', 'price' => 12.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 200, 'description' => 'A shipwreck survivor discovers a scientist creating human-like beasts.'],

            // Horror & Mystery
            ['title' => 'The Strange Case of Dr Jekyll and Mr Hyde', 'slug' => 'jekyll-and-hyde', 'category_slug' => 'horror', 'author_slug' => 'robert-louis-stevenson', 'price' => 10.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 140, 'description' => 'A tale of duality and the darkness within human nature.'],
            ['title' => 'Dracula', 'slug' => 'dracula', 'category_slug' => 'horror', 'author_slug' => 'bram-stoker', 'price' => 14.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 420, 'description' => 'The legendary Count Dracula comes to England in this gothic horror masterpiece.'],
            ['title' => 'The Tell-Tale Heart', 'slug' => 'tell-tale-heart', 'category_slug' => 'horror', 'author_slug' => 'edgar-allan-poe', 'price' => 8.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => true, 'pages' => 50, 'description' => 'A haunting tale of murder and guilt told by an unreliable narrator.'],
            ['title' => 'The Fall of the House of Usher', 'slug' => 'fall-house-usher', 'category_slug' => 'horror', 'author_slug' => 'edgar-allan-poe', 'price' => 9.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 60, 'description' => 'A family\'s ancient mansion holds dark secrets.'],
            ['title' => 'The Pit and the Pendulum', 'slug' => 'pit-pendulum', 'category_slug' => 'horror', 'author_slug' => 'edgar-allan-poe', 'price' => 8.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 45, 'description' => 'A prisoner faces horrifying tortures in the Spanish Inquisition.'],

            // Adventure
            ['title' => 'Treasure Island', 'slug' => 'treasure-island', 'category_slug' => 'adventure', 'author_slug' => 'robert-louis-stevenson', 'price' => 12.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 300, 'description' => 'Young Jim Hawkins embarks on a perilous treasure hunt with pirates.'],
            ['title' => 'Kidnapped', 'slug' => 'kidnapped', 'category_slug' => 'adventure', 'author_slug' => 'robert-louis-stevenson', 'price' => 13.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 320, 'description' => 'A young man is kidnapped and swept into the wilds of Scotland.'],
            ['title' => 'The Adventures of Tom Sawyer', 'slug' => 'adventures-tom-sawyer', 'category_slug' => 'adventure', 'author_slug' => 'mark-twain', 'price' => 11.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 280, 'description' => 'The mischievous adventures of a boy growing up along the Mississippi River.'],
            ['title' => 'Adventures of Huckleberry Finn', 'slug' => 'huckleberry-finn', 'category_slug' => 'adventure', 'author_slug' => 'mark-twain', 'price' => 13.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 350, 'description' => 'Huck escapes down the Mississippi with a runaway slave in this American masterpiece.'],
            ['title' => 'The Count of Monte Cristo', 'slug' => 'count-monte-cristo', 'category_slug' => 'adventure', 'author_slug' => 'alexandre-dumas', 'price' => 19.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 1200, 'description' => 'A tale of betrayal, imprisonment, and magnificent revenge.'],
            ['title' => 'The Three Musketeers', 'slug' => 'three-musketeers', 'category_slug' => 'adventure', 'author_slug' => 'alexandre-dumas', 'price' => 16.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 600, 'description' => 'D\'Artagnan joins three legendary musketeers in service to the king.'],
            ['title' => 'Gulliver\'s Travels', 'slug' => 'gullivers-travels', 'category_slug' => 'adventure', 'author_slug' => 'jonathan-swift', 'price' => 12.99, 'is_featured' => true, 'is_bestseller' => false, 'is_new' => false, 'pages' => 350, 'description' => 'Lemuel Gulliver visits strange lands of tiny people and giants.'],
            ['title' => 'The Man Who Would Be King', 'slug' => 'man-would-be-king', 'category_slug' => 'adventure', 'author_slug' => 'rudyard-kipling', 'price' => 11.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 180, 'description' => 'Two adventurers seek to become kings in a remote mountain kingdom.'],

            // Fantasy
            ['title' => 'Alice\'s Adventures in Wonderland', 'slug' => 'alice-wonderland', 'category_slug' => 'fantasy', 'author_slug' => 'lewis-carroll', 'price' => 13.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 200, 'description' => 'Alice falls down a rabbit hole into a fantastical world of nonsense and wonder.'],
            ['title' => 'Through the Looking-Glass', 'slug' => 'through-looking-glass', 'category_slug' => 'fantasy', 'author_slug' => 'lewis-carroll', 'price' => 12.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 220, 'description' => 'Alice enters a mirror-world where everything is reversed.'],
            ['title' => 'The Jungle Book', 'slug' => 'jungle-book', 'category_slug' => 'fantasy', 'author_slug' => 'rudyard-kipling', 'price' => 11.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 200, 'description' => 'The Mowgli stories and other tales of animals in the Indian jungle.'],
            ['title' => 'The Prisoner of Zenda', 'slug' => 'prisoner-zenda', 'category_slug' => 'fantasy', 'author_slug' => 'anthony-hope', 'price' => 12.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 300, 'description' => 'A Englishman impersonates a king in this swashbuckling romance.'],

            // Russian Classics
            ['title' => 'Crime and Punishment', 'slug' => 'crime-and-punishment', 'category_slug' => 'classic-literature', 'author_slug' => 'fyodor-dostoevsky', 'price' => 17.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 550, 'description' => 'A student\'s psychological torment after committing a terrible crime.'],
            ['title' => 'The Brothers Karamazov', 'slug' => 'brothers-karamazov', 'category_slug' => 'classic-literature', 'author_slug' => 'fyodor-dostoevsky', 'price' => 21.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 800, 'description' => 'A philosophical novel exploring faith, doubt, and morality through the Karamazov family.'],
            ['title' => 'War and Peace', 'slug' => 'war-and-peace', 'category_slug' => 'classic-literature', 'author_slug' => 'leo-tolstoy', 'price' => 24.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 1200, 'description' => 'An epic tale of Napoleonic Russia and the human experience of war and peace.'],
            ['title' => 'Anna Karenina', 'slug' => 'anna-karenina', 'category_slug' => 'romance', 'author_slug' => 'leo-tolstoy', 'price' => 18.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 800, 'description' => 'A tragic love story set among the Russian aristocracy.'],
            ['title' => 'The Metamorphosis', 'slug' => 'metamorphosis', 'category_slug' => 'classic-literature', 'author_slug' => 'franz-kafka', 'price' => 10.99, 'is_featured' => true, 'is_bestseller' => false, 'is_new' => false, 'pages' => 100, 'description' => 'Gregor Samsa awakens to find himself transformed into a giant insect.'],
            ['title' => 'Heart of Darkness', 'slug' => 'heart-of-darkness', 'category_slug' => 'classic-literature', 'author_slug' => 'joseph-conrad', 'price' => 11.99, 'is_featured' => true, 'is_bestseller' => false, 'is_new' => false, 'pages' => 120, 'description' => 'Marlow journeys into the Congo and confronts the darkness within humanity.'],

            // Other Classics
            ['title' => 'The Picture of Dorian Gray', 'slug' => 'dorian-gray', 'category_slug' => 'classic-literature', 'author_slug' => 'oscar-wilde', 'price' => 12.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 250, 'description' => 'A portrait ages while a young man stays beautiful, bearing his sins.'],
            ['title' => 'The Importance of Being Earnest', 'slug' => 'importance-being-earnest', 'category_slug' => 'classic-literature', 'author_slug' => 'oscar-wilde', 'price' => 10.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 150, 'description' => 'A witty comedy of mistaken identities and love.'],
            ['title' => 'Silas Marner', 'slug' => 'silas-marner', 'category_slug' => 'classic-literature', 'author_slug' => 'george-eliot', 'price' => 12.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 250, 'description' => 'A weaver\'s life changes when he adopts an orphaned child.'],
            ['title' => 'Les Misérables', 'slug' => 'les-miserables', 'category_slug' => 'classic-literature', 'author_slug' => 'victor-hugo', 'price' => 22.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 1200, 'description' => 'Jean Valjean\'s journey of redemption against the backdrop of revolutionary France.'],
            ['title' => 'The Hunchback of Notre-Dame', 'slug' => 'hunchback-notre-dame', 'category_slug' => 'classic-literature', 'author_slug' => 'victor-hugo', 'price' => 18.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 700, 'description' => 'The tragic tale of Quasimodo and his love for the gypsy dancer.'],
            ['title' => 'Moby-Dick', 'slug' => 'moby-dick', 'category_slug' => 'adventure', 'author_slug' => 'herman-melville', 'price' => 16.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 550, 'description' => 'Captain Ahab\'s obsessive quest for the white whale.'],
            ['title' => 'Tess of the d\'Urbervilles', 'slug' => 'tess-durbervilles', 'category_slug' => 'classic-literature', 'author_slug' => 'thomas-hardy', 'price' => 14.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 400, 'description' => 'A pure woman destroyed by the rigid moral codes of Victorian society.'],
            ['title' => 'The Turn of the Screw', 'slug' => 'turn-of-the-screw', 'category_slug' => 'horror', 'author_slug' => 'henry-james', 'price' => 11.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 150, 'description' => 'A governess believes ghosts are haunting the children in her care.'],

            // Poetry
            ['title' => 'Leaves of Grass', 'slug' => 'leaves-of-grass', 'category_slug' => 'poetry', 'author_slug' => 'walt-whitman', 'price' => 14.99, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'pages' => 400, 'description' => 'Whitman\'s groundbreaking poetry celebrating America and the individual.'],
            ['title' => 'The Complete Poems of Emily Dickinson', 'slug' => 'emily-dickinson-poems', 'category_slug' => 'poetry', 'author_slug' => 'emily-dickinson', 'price' => 16.99, 'is_featured' => true, 'is_bestseller' => false, 'is_new' => false, 'pages' => 800, 'description' => 'The collected poems of one of America\'s greatest poets.'],

            // Children
            ['title' => 'The Tale of Peter Rabbit', 'slug' => 'peter-rabbit', 'category_slug' => 'childrens-literature', 'author_slug' => 'beatrix-potter', 'price' => 8.99, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'pages' => 50, 'description' => 'A mischievous rabbit disobeys his mother and ventures into Mr. McGregor\'s garden.'],
        ];



        foreach ($booksData as $book) {
            $category = $categories[$book['category_slug']];
            $author = $authors[$book['author_slug']];

            Book::firstOrCreate(
                ['slug' => $book['slug']],
                [
                    'title' => $book['title'],
                    'category_id' => $category->id,
                    'author_id' => $author->id,
                    'description' => $book['description'],
                    'isbn' => '978-' . rand(100000000, 999999999),
                    'price' => $book['price'],
                    'sale_price' => rand(0, 1) ? round($book['price'] * 0.8, 2) : null,
                    'stock' => rand(5, 100),
                    'pages' => $book['pages'],
                    'publisher' => 'Classic Editions',
                    'language' => 'English',
                    'format' => 'paperback',
                    'is_featured' => $book['is_featured'],
                    'is_bestseller' => $book['is_bestseller'],
                    'is_new' => $book['is_new'],
                    'is_active' => true,
                    'rating' => rand(40, 50) / 10,
                    'rating_count' => rand(10, 1000),
                ]
            );
        }

        // Create coupons
        Coupon::firstOrCreate(
            ['code' => 'CLASSIC10'],
            [
                'type' => 'percentage',
                'value' => 10,
                'min_order_amount' => 25,
                'is_active' => true,
            ]
        );

        Coupon::firstOrCreate(
            ['code' => 'READER20'],
            [
                'type' => 'fixed',
                'value' => 20,
                'min_order_amount' => 50,
                'max_discount' => 25,
                'is_active' => true,
            ]
        );

        // Create hero slider entries using featured books
        $featuredBooks = Book::where('is_featured', true)->take(5)->get();
        $order = 1;
        foreach ($featuredBooks as $book) {
            \App\Models\SliderBook::firstOrCreate(
                ['book_id' => $book->id],
                [
                    'order' => $order++,
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Public domain books seeded successfully!');
    }
}

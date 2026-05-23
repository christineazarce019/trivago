<?php
$destinations = [
    [
        'name' => 'Maldives',
        'country' => 'Indian Ocean',
        'properties' => 234,
        'avgPrice' => 425,
        'popular' => true,
        'image' => 'https://images.unsplash.com/photo-1776762893101-7d498c970688?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
        'description' => 'Pristine beaches, crystal-clear waters, and overwater bungalows'
    ],
    [
        'name' => 'Santorini',
        'country' => 'Greece',
        'properties' => 156,
        'avgPrice' => 320,
        'popular' => true,
        'image' => 'https://images.unsplash.com/photo-1761925280857-0edbb9f0f2ea?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
        'description' => 'Iconic white-washed villages perched on dramatic volcanic cliffs'
    ],
    [
        'name' => 'Bali',
        'country' => 'Indonesia',
        'properties' => 312,
        'avgPrice' => 285,
        'popular' => true,
        'image' => 'https://images.unsplash.com/photo-1761254088615-3feefa51fe8c?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
        'description' => 'Tropical paradise with lush rice terraces and spiritual temples'
    ],
    [
        'name' => 'Dubai',
        'country' => 'UAE',
        'properties' => 189,
        'avgPrice' => 510,
        'popular' => true,
        'image' => 'https://images.unsplash.com/photo-1776761731008-7282c41020e7?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
        'description' => 'Ultra-modern city of superlatives and desert adventures'
    ],
    [
        'name' => 'Paris',
        'country' => 'France',
        'properties' => 445,
        'avgPrice' => 390,
        'popular' => false,
        'image' => 'https://images.unsplash.com/photo-1775866914767-7e4646f2481a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
        'description' => 'The city of light, romance, and timeless elegance'
    ],
    [
        'name' => 'Tokyo',
        'country' => 'Japan',
        'properties' => 378,
        'avgPrice' => 340,
        'popular' => false,
        'image' => 'https://images.unsplash.com/photo-1777169794972-12095816073b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
        'description' => 'Where ancient traditions meet cutting-edge innovation'
    ],
    [
        'name' => 'Phuket',
        'country' => 'Thailand',
        'properties' => 267,
        'avgPrice' => 195,
        'popular' => false,
        'image' => 'https://images.unsplash.com/photo-1775866914882-9f0d58aa3372?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
        'description' => 'Stunning beaches, vibrant nightlife, and Thai hospitality'
    ],
    [
        'name' => 'New York',
        'country' => 'USA',
        'properties' => 521,
        'avgPrice' => 450,
        'popular' => false,
        'image' => 'https://images.unsplash.com/photo-1776763255122-3d35e32aee64?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080',
        'description' => 'The city that never sleeps, where dreams come alive'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Destinations | Trivago Style</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --background: 0 0% 100%;
            --primary: 221.2 83.2% 53.3%;
            --secondary: 210 40% 96.1%;
            --accent: 210 40% 96.1%;
            --card: 0 0% 100%;
            --border: 214.3 31.8% 91.4%;
        }
        .bg-background { background-color: hsl(var(--background)); }
        .bg-card { background-color: hsl(var(--card)); }
        .bg-primary\/10 { background-color: hsl(var(--primary) / 0.1); }
        .bg-accent\/20 { background-color: hsl(var(--accent) / 0.2); }
        .bg-secondary\/30 { background-color: hsl(var(--secondary) / 0.3); }
        .text-primary { color: hsl(var(--primary)); }
        .text-muted-foreground { color: hsl(215.4 16.3% 46.9%); }
        .border-border { border-color: hsl(var(--border)); }
        .hover\:shadow-lg:hover { box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1); }
        .transition-all { transition: all 0.3s ease; }
        .group:hover .group-hover\:scale-105 { transform: scale(1.05); }
    </style>
</head>
<body class="bg-background font-sans">
    <div class="min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-12">
                <h1 class="text-4xl md:text-5xl font-light mb-4">Explore Destinations</h1>
                <p class="text-lg text-muted-foreground">Discover your next dream getaway from our curated collection</p>
            </div>

            <!-- Stats Cards -->
            <div class="bg-gradient-to-br from-primary/5 via-secondary/10 to-accent/5 rounded-2xl p-8 mb-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-4 text-3xl">📍</div>
                        <div class="text-3xl font-medium mb-2">150+</div>
                        <div class="text-sm text-muted-foreground">Countries Worldwide</div>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 rounded-2xl bg-accent/20 flex items-center justify-center mx-auto mb-4 text-3xl">🏢</div>
                        <div class="text-3xl font-medium mb-2">50,000+</div>
                        <div class="text-sm text-muted-foreground">Luxury Properties</div>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 rounded-2xl bg-secondary/30 flex items-center justify-center mx-auto mb-4 text-3xl">📈</div>
                        <div class="text-3xl font-medium mb-2">4.8/5</div>
                        <div class="text-sm text-muted-foreground">Average Guest Rating</div>
                    </div>
                </div>
            </div>

            <!-- Popular Destinations -->
            <div class="mb-8">
                <h2 class="text-2xl font-light mb-6">Popular Destinations</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php foreach ($destinations as $dest): if ($dest['popular']): ?>
                    <a href="search.php?destination=<?php echo urlencode($dest['name']); ?>" class="group block cursor-pointer">
                        <div class="relative aspect-[4/5] rounded-2xl overflow-hidden mb-4">
                            <img src="<?php echo htmlspecialchars($dest['image']); ?>" alt="<?php echo htmlspecialchars($dest['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                <h3 class="text-xl font-medium mb-1"><?php echo htmlspecialchars($dest['name']); ?></h3>
                                <p class="text-sm text-white/80 mb-2"><?php echo htmlspecialchars($dest['country']); ?></p>
                                <p class="text-xs text-white/70"><?php echo $dest['properties']; ?> properties</p>
                            </div>
                        </div>
                    </a>
                    <?php endif; endforeach; ?>
                </div>
            </div>

            <!-- More Destinations List -->
            <div>
                <h2 class="text-2xl font-light mb-6">More Destinations</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($destinations as $dest): if (!$dest['popular']): ?>
                    <a href="search.php?destination=<?php echo urlencode($dest['name']); ?>" class="bg-card rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all group block cursor-pointer">
                        <div class="flex flex-col sm:flex-row">
                            <div class="sm:w-64 h-48 sm:h-auto flex-shrink-0">
                                <img src="<?php echo htmlspecialchars($dest['image']); ?>" alt="<?php echo htmlspecialchars($dest['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="flex-1 p-6">
                                <h3 class="text-xl font-medium mb-2"><?php echo htmlspecialchars($dest['name']); ?></h3>
                                <p class="text-sm text-muted-foreground mb-4"><?php echo htmlspecialchars($dest['country']); ?></p>
                                <p class="text-sm text-muted-foreground mb-4"><?php echo htmlspecialchars($dest['description']); ?></p>
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-muted-foreground"><?php echo $dest['properties']; ?> properties</div>
                                    <div class="text-sm">
                                        <span class="text-muted-foreground">from </span>
                                        <span class="text-lg font-medium text-primary">$<?php echo $dest['avgPrice']; ?></span>
                                        <span class="text-muted-foreground">/night</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php endif; endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
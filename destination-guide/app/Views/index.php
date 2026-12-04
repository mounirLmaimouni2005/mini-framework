
<?php
// Expected variables: $destinations and $categories
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destination Guide | Explore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 flex flex-col">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/" class="text-2xl font-bold text-indigo-600">
                Destination Guide
            </a>

            <div class="flex items-center gap-6">
                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/" class="text-indigo-600 font-semibold">
                    Destinations
                </a>

                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/categories" class="text-slate-600 hover:text-indigo-600">
                    Categories
                </a>
            </div>

        </nav>
    </header>


    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-10">

        <!-- Page Introduction -->
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-slate-900">
                Explore Destinations
            </h1>

            <p class="mt-2 text-slate-500">
                Discover amazing places and add new destinations.
            </p>
        </div>


        <!-- Add Destination Form -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-12">

            <h2 class="text-xl font-bold mb-6">
                Add New Destination
            </h2>

            <form action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/destinations" method="POST" class="space-y-5">

                <div>
                    <label for="name" class="block text-sm font-medium mb-2">
                        Destination Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Example: Marrakech"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                </div>


                <div>
                    <label for="description" class="block text-sm font-medium mb-2">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Describe this destination..."
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500"
                    ></textarea>
                </div>


                <div>
                    <label for="category_id" class="block text-sm font-medium mb-2">
                        Category
                    </label>

                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        <option value="">Select a category</option>

                        <?php foreach ($categories as $category): ?>
                            <option value="<?= htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>


                <button
                    type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg transition"
                >
                    Add Destination
                </button>

            </form>
        </section>


        <!-- Destinations List -->
        <section>

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold">
                    All Destinations
                </h2>

                <span class="text-sm text-slate-500">
                     <?= count($destinations ?? []) ?> destinations                </span>
            </div>


            <?php if (!empty($destinations)): ?>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <?php foreach ($destinations as $destination): ?>

                        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md transition">

                            <span class="inline-block bg-indigo-50 text-indigo-600 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                                <?= htmlspecialchars($destination['category_name'], ENT_QUOTES, 'UTF-8') ?>
                            </span>

                            <h3 class="text-xl font-bold text-slate-900 mb-3">
                                <?= htmlspecialchars($destination['name'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p class="text-slate-600 leading-relaxed">
                                <?= htmlspecialchars($destination['description'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center">
                    <h3 class="text-lg font-semibold text-slate-700">
                        No destinations yet
                    </h3>

                    <p class="text-slate-500 mt-2">
                        Start by adding your first destination.
                    </p>
                </div>

            <?php endif; ?>

        </section>

    </main>


    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center">
            <p class="text-sm">
                &copy; <?= date('Y') ?> Destination Guide. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>


<?php
// Expected variable: $categories
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destination Guide | Categories</title>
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
                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/" class="text-slate-600 hover:text-indigo-600">
                    Destinations
                </a>

                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/categories" class="text-indigo-600 font-semibold">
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
                Manage Categories
            </h1>

            <p class="mt-2 text-slate-500">
                Create and manage destination categories.
            </p>
        </div>


        <!-- Add Category Form -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-12">

            <h2 class="text-xl font-bold mb-6">
                Add New Category
            </h2>

            <form action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/categories" method="POST" class="space-y-5">

                <div>
                    <label for="name" class="block text-sm font-medium mb-2">
                        Category Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Example: Nature"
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
                        placeholder="Describe this category..."
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500"
                    ></textarea>
                </div>


                <button
                    type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg transition"
                >
                    Add Category
                </button>

            </form>
        </section>


        <!-- Categories List -->
        <section>

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold">
                    All Categories
                </h2>

                <span class="text-sm text-slate-500">
                    <?= count($categories) ?> categories
                </span>
            </div>


            <?php if (!empty($categories)): ?>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <?php foreach ($categories as $category): ?>

                        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:shadow-md transition">

                            <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center font-bold mb-4">
                                #
                            </div>

                            <h3 class="text-xl font-bold text-slate-900 mb-3">
                                <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p class="text-slate-600 leading-relaxed">
                                <?= htmlspecialchars($category['description'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center">
                    <h3 class="text-lg font-semibold text-slate-700">
                        No categories yet
                    </h3>

                    <p class="text-slate-500 mt-2">
                        Start by creating your first category.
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

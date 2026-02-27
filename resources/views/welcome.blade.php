<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('tablelink_icon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body>
        <div class="max-w-4xl mx-auto p-8">
            <img src="{{ asset('tablelink.png') }}" alt="Tablelink" class="h-10 mb-8">
            <h1 class="text-4xl font-bold mb-4">Transaction Dashboard Application</h1>

            <hr class="my-8 border-gray-300">

            <section class="mb-8">
                <h2 class="text-2xl font-semibold mb-3">📌 Overview</h2>
                <p class="mb-3">The <strong>Transaction Dashboard Application</strong> is a full-stack system designed to analyze transactional relationships between users and items.</p>
                <p class="mb-3">The primary goal of this dashboard is to provide stakeholders with actionable insights into:</p>
                <ul class="list-disc pl-6 mb-3">
                    <li>Which items are currently <strong>trending</strong></li>
                    <li>How transaction activity evolves over time</li>
                    <li>What <strong>strategic actions</strong> should be taken based on data patterns</li>
                </ul>
                <p class="mb-3">Users can analyze data across flexible time ranges:</p>
                <ul class="list-disc pl-6 mb-3">
                    <li><strong>Daily</strong></li>
                    <li><strong>Weekly</strong></li>
                    <li><strong>Monthly</strong></li>
                </ul>
                <p>This system transforms raw transactional data into meaningful business intelligence.</p>
            </section>

            <hr class="my-8 border-gray-300">

            <section class="mb-8">
                <h2 class="text-2xl font-semibold mb-3">🎯 Project Objectives</h2>
                <p class="mb-3">Build a dashboard application that:</p>
                <ul class="list-disc pl-6 mb-3">
                    <li>Consumes transaction data via a RESTful API</li>
                    <li>Clearly visualizes relationships between transactions and their actors (buyers & sellers)</li>
                    <li>Enables interactive and dynamic data exploration</li>
                </ul>
                <p class="mb-3">The dashboard empowers users to:</p>
                <ul class="list-disc pl-6 mb-3">
                    <li>Explore <strong>entity relationships</strong></li>
                    <li>Discover <strong>market trends</strong></li>
                    <li>Generate <strong>data-driven insights</strong></li>
                    <li>Make <strong>strategic decisions</strong> based on transaction patterns</li>
                </ul>
            </section>

            <hr class="my-8 border-gray-300">

            <section class="mb-8">
                <h2 class="text-2xl font-semibold mb-3">🛠 Tech Stack</h2>

                <h3 class="text-xl font-semibold mb-2">Backend — Laravel</h3>
                <ul class="list-disc pl-6 mb-4">
                    <li>RESTful API architecture</li>
                    <li>Eloquent ORM</li>
                    <li>MySQL database</li>
                    <li>Clean and scalable service structure</li>
                </ul>

                <h3 class="text-xl font-semibold mb-2">Frontend — React + TypeScript</h3>
                <ul class="list-disc pl-6 mb-4">
                    <li>Component-driven architecture</li>
                    <li>Fully customizable UI (shadcn/ui preferred)</li>
                    <li>API-driven state management</li>
                    <li>Reusable visualization components</li>
                </ul>

                <h3 class="text-xl font-semibold mb-2">Database — MySQL</h3>
                <ul class="list-disc pl-6 mb-3">
                    <li>Normalized structure (up to <strong>Third Normal Form / 3NF</strong>)</li>
                    <li>UUID-based primary keys</li>
                    <li>Proper foreign key constraints</li>
                </ul>
            </section>

            <hr class="my-8 border-gray-300">

            <section class="mb-8">
                <h2 class="text-2xl font-semibold mb-3">🗄 Database Schema</h2>

                <h3 class="text-xl font-semibold mb-2">1️⃣ Users</h3>
                <p class="mb-2">Represents both buyers and sellers.</p>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Column</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Type</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">id</td>
                                <td class="border border-gray-300 px-4 py-2">UUID (PK)</td>
                                <td class="border border-gray-300 px-4 py-2">Primary identifier</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">name</td>
                                <td class="border border-gray-300 px-4 py-2">string</td>
                                <td class="border border-gray-300 px-4 py-2">User full name</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">email</td>
                                <td class="border border-gray-300 px-4 py-2">string (unique)</td>
                                <td class="border border-gray-300 px-4 py-2">User email address</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">email_verified_at</td>
                                <td class="border border-gray-300 px-4 py-2">timestamp (nullable)</td>
                                <td class="border border-gray-300 px-4 py-2">Email verification timestamp</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">password</td>
                                <td class="border border-gray-300 px-4 py-2">string</td>
                                <td class="border border-gray-300 px-4 py-2">Encrypted password</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">type</td>
                                <td class="border border-gray-300 px-4 py-2">enum (`foreign`, `domestic`)</td>
                                <td class="border border-gray-300 px-4 py-2">User classification</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">remember_token</td>
                                <td class="border border-gray-300 px-4 py-2">string</td>
                                <td class="border border-gray-300 px-4 py-2">Authentication token</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">created_at</td>
                                <td class="border border-gray-300 px-4 py-2">timestamp</td>
                                <td class="border border-gray-300 px-4 py-2">Record creation timestamp</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">updated_at</td>
                                <td class="border border-gray-300 px-4 py-2">timestamp</td>
                                <td class="border border-gray-300 px-4 py-2">Record last update timestamp</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h3 class="text-xl font-semibold mb-2">2️⃣ Items</h3>
                <p class="mb-2">Represents tradable products in the system.</p>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Column</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Type</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">id</td>
                                <td class="border border-gray-300 px-4 py-2">UUID (PK)</td>
                                <td class="border border-gray-300 px-4 py-2">Primary identifier</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">item_code</td>
                                <td class="border border-gray-300 px-4 py-2">string (unique)</td>
                                <td class="border border-gray-300 px-4 py-2">Unique item code</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">item_name</td>
                                <td class="border border-gray-300 px-4 py-2">string</td>
                                <td class="border border-gray-300 px-4 py-2">Name of the item</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">minimum_price</td>
                                <td class="border border-gray-300 px-4 py-2">integer</td>
                                <td class="border border-gray-300 px-4 py-2">Minimum allowed transaction price</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">maximum_price</td>
                                <td class="border border-gray-300 px-4 py-2">integer</td>
                                <td class="border border-gray-300 px-4 py-2">Maximum allowed transaction price</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">created_at</td>
                                <td class="border border-gray-300 px-4 py-2">timestamp</td>
                                <td class="border border-gray-300 px-4 py-2">Record creation timestamp</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">updated_at</td>
                                <td class="border border-gray-300 px-4 py-2">timestamp</td>
                                <td class="border border-gray-300 px-4 py-2">Record last update timestamp</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h3 class="text-xl font-semibold mb-2">3️⃣ Transactions</h3>
                <p class="mb-2">Represents trade activity between users.</p>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Column</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Type</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">id</td>
                                <td class="border border-gray-300 px-4 py-2">UUID (PK)</td>
                                <td class="border border-gray-300 px-4 py-2">Primary identifier</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">buyer_id</td>
                                <td class="border border-gray-300 px-4 py-2">UUID (FK → users.id)</td>
                                <td class="border border-gray-300 px-4 py-2">Reference to buyer</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">seller_id</td>
                                <td class="border border-gray-300 px-4 py-2">UUID (FK → users.id)</td>
                                <td class="border border-gray-300 px-4 py-2">Reference to seller</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">item_id</td>
                                <td class="border border-gray-300 px-4 py-2">UUID (FK → items.id)</td>
                                <td class="border border-gray-300 px-4 py-2">Reference to traded item</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">quantity</td>
                                <td class="border border-gray-300 px-4 py-2">integer</td>
                                <td class="border border-gray-300 px-4 py-2">Quantity traded</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">price</td>
                                <td class="border border-gray-300 px-4 py-2">integer</td>
                                <td class="border border-gray-300 px-4 py-2">Final transaction price</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">created_at</td>
                                <td class="border border-gray-300 px-4 py-2">timestamp</td>
                                <td class="border border-gray-300 px-4 py-2">Record creation timestamp</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">updated_at</td>
                                <td class="border border-gray-300 px-4 py-2">timestamp</td>
                                <td class="border border-gray-300 px-4 py-2">Record last update timestamp</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <hr class="my-8 border-gray-300">

            <section class="mb-8">
                <h2 class="text-2xl font-semibold mb-3">🔗 Data Relationships</h2>
                <ul class="list-disc pl-6 mb-3">
                    <li>A <strong>User</strong> can act as either a <strong>buyer</strong> or a <strong>seller</strong></li>
                    <li>A <strong>User</strong> can participate in multiple transactions</li>
                    <li>An <strong>Item</strong> can appear in multiple transactions</li>
                    <li>Each <strong>Transaction</strong> belongs to:
                        <ul class="list-disc pl-6 mt-2">
                            <li>One buyer (<code>User</code>)</li>
                            <li>One seller (<code>User</code>)</li>
                            <li>One item (<code>Item</code>)</li>
                        </ul>
                    </li>
                </ul>

                <h3 class="text-lg font-semibold mb-2">Conceptual Relationship Diagram</h3>
                <pre class="bg-gray-100 p-4 rounded border border-gray-300"><code>User (buyer)  ─┐
               ├── Transaction ─── Item
User (seller) ─┘</code></pre>
            </section>

            <hr class="my-8 border-gray-300">

            <section class="mb-8">
                <h2 class="text-2xl font-semibold mb-3">🚀 Backend Requirements (Laravel)</h2>
                <p class="mb-3">The API must:</p>
                <ul class="list-disc pl-6 mb-3">
                    <li>Support time-based filtering (Daily / Weekly / Monthly)</li>
                    <li>Provide aggregated transaction metrics</li>
                    <li>Support item trend analysis</li>
                    <li>Enable relationship-based queries (buyer ↔ seller ↔ item)</li>
                    <li>Be scalable and maintain clean separation of concerns</li>
                </ul>
                <p>API structure and endpoint design are fully customizable.</p>
            </section>

            <hr class="my-8 border-gray-300">

            <section class="mb-8">
                <h2 class="text-2xl font-semibold mb-3">🎨 Frontend Requirements (React + TypeScript)</h2>
                <p class="mb-3">The frontend must:</p>
                <ul class="list-disc pl-6 mb-3">
                    <li>Use a customizable component library (shadcn/ui preferred)</li>
                    <li>Implement the following visualization components:
                        <ul class="list-disc pl-6 mt-2">
                            <li>📊 Data Table</li>
                            <li>📈 Line Chart</li>
                            <li>📊 Bar Chart</li>
                            <li>🥧 Pie Chart</li>
                        </ul>
                    </li>
                    <li>Support dynamic filtering (date range, user type, item, etc.)</li>
                    <li>Follow modular and reusable architecture principles</li>
                    <li>Maintain clean state management and separation of concerns</li>
                </ul>
            </section>

            <hr class="my-8 border-gray-300">

            <section class="mb-8">
                <h2 class="text-2xl font-semibold mb-3">📊 Score Composition</h2>
                <p class="mb-3">The project will be evaluated based on the following criteria:</p>
                <div class="overflow-x-auto mb-4">
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Component</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Points</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2"><strong>Backend Implementation</strong></td>
                                <td class="border border-gray-300 px-4 py-2">20</td>
                                <td class="border border-gray-300 px-4 py-2">API architecture, database design, code quality, and scalability</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2"><strong>Support Filter at Backend</strong></td>
                                <td class="border border-gray-300 px-4 py-2">10</td>
                                <td class="border border-gray-300 px-4 py-2">Time-based filtering and query parameter handling</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2"><strong>Data Table</strong></td>
                                <td class="border border-gray-300 px-4 py-2">7.5</td>
                                <td class="border border-gray-300 px-4 py-2">Interactive data table with sorting, pagination, and search functionality</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2"><strong>Line Chart</strong></td>
                                <td class="border border-gray-300 px-4 py-2">7.5</td>
                                <td class="border border-gray-300 px-4 py-2">Time-series visualization for trend analysis</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2"><strong>Bar Chart</strong></td>
                                <td class="border border-gray-300 px-4 py-2">7.5</td>
                                <td class="border border-gray-300 px-4 py-2">Comparative data visualization</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2"><strong>Pie Chart</strong></td>
                                <td class="border border-gray-300 px-4 py-2">7.5</td>
                                <td class="border border-gray-300 px-4 py-2">Distribution and proportion visualization</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2"><strong>Minimum of 4 Data Classifications</strong></td>
                                <td class="border border-gray-300 px-4 py-2">20</td>
                                <td class="border border-gray-300 px-4 py-2">Multiple data analytic methods</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2"><strong>Support Filter for Whole Dashboard</strong></td>
                                <td class="border border-gray-300 px-4 py-2">10</td>
                                <td class="border border-gray-300 px-4 py-2">Unified filtering system across all visualizations</td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2"><strong>Additional Improvements</strong></td>
                                <td class="border border-gray-300 px-4 py-2">10</td>
                                <td class="border border-gray-300 px-4 py-2">Extra features, optimizations, UX enhancements, and creative implementations</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="font-semibold"><strong>Total Score: 100 points</strong></p>
            </section>
        </div>

        <!-- Footer -->
        <footer class="text-center py-8 mt-12 border-t border-gray-300">
            <div class="text-gray-600 flex flex-row items-center justify-center gap-2">Powered by <img src="{{ asset('tablelink.png') }}" alt="Tablelink" class="h-4"> - @php echo date('Y'); @endphp</div>
        </footer>
    </body>
</html>

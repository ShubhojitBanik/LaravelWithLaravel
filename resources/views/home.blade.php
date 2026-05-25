<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laravel With Laravel</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-slate-950 text-white overflow-x-hidden">

    <div class="min-h-screen flex flex-col items-center px-6 py-20">

        <!-- HERO -->

        <h1 class="text-7xl font-black mb-6 text-center">

            Laravel With Laravel

        </h1>

        <p class="text-slate-400 text-2xl mb-20 text-center">

            Visualizing MVC Architecture

        </p>

        <!-- MVC FLOW -->

        <div class="flex flex-wrap justify-center items-center gap-6 mb-20">

            <div
            class="card bg-pink-500"
            onclick="showInfo('request')"
            >
                Request
            </div>

            <div class="arrow">→</div>

            <div
            class="card bg-purple-500"
            onclick="showInfo('route')"
            >
                Route
            </div>

            <div class="arrow">→</div>

            <div
            class="card bg-indigo-500"
            onclick="showInfo('controller')"
            >
                Controller
            </div>

            <div class="arrow">→</div>

            <div
            class="card bg-cyan-500"
            onclick="showInfo('model')"
            >
                Model
            </div>

            <div class="arrow">→</div>

            <div
            class="card bg-emerald-500"
            onclick="showInfo('database')"
            >
                Database
            </div>

            <div class="arrow">→</div>

            <div
            class="card bg-orange-500"
            onclick="showInfo('view')"
            >
                View
            </div>

        </div>

        <!-- INFO PANEL -->

        <div
        id="infoBox"
        class="bg-slate-900 border border-slate-700 rounded-3xl p-10 max-w-4xl w-full text-center shadow-2xl"
        >

            <h2
            id="title"
            class="text-4xl font-bold mb-6"
            >

                Laravel MVC

            </h2>

            <p
            id="description"
            class="text-slate-300 text-xl leading-10 whitespace-pre-line"
            >

                Click any card to explore Laravel architecture.

            </p>

        </div>

        <!-- PROJECT STRUCTURE -->

        <div class="w-full max-w-6xl mt-24">

            <h2 class="text-5xl font-black mb-14 text-center">

                Laravel Project Structure

            </h2>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <div class="folderCard">

                    <h3>routes/web.php</h3>

                    <p>

                        Defines application routes and endpoints.

                    </p>

                </div>

                <div class="folderCard">

                    <h3>Controllers</h3>

                    <p>

                        Contains application business logic.

                    </p>

                </div>

                <div class="folderCard">

                    <h3>Models</h3>

                    <p>

                        Handles database operations using Eloquent ORM.

                    </p>

                </div>

                <div class="folderCard">

                    <h3>Blade Views</h3>

                    <p>

                        Frontend rendering system for Laravel.

                    </p>

                </div>

                <div class="folderCard">

                    <h3>Migrations</h3>

                    <p>

                        Database version control and schema management.

                    </p>

                </div>

                <div class="folderCard">

                    <h3>Middleware</h3>

                    <p>

                        Filters and secures incoming requests.

                    </p>

                </div>

            </div>

        </div>

    </div>

    <style>

        body {

            background:
            radial-gradient(circle at top,
            #0f172a,
            #020617);

        }

        .card {

            padding: 30px 45px;

            border-radius: 25px;

            font-size: 24px;

            font-weight: bold;

            cursor: pointer;

            box-shadow:
            0 10px 40px rgba(255,255,255,0.1);

            animation:
            float 3s ease-in-out infinite;

            transition: 0.4s;

        }

        .card:hover {

            transform: scale(1.08);

            box-shadow:
            0 15px 50px rgba(255,255,255,0.2);

        }

        .arrow {

            font-size: 50px;

            color: #94a3b8;

        }

        .folderCard {

            background: rgba(15,23,42,0.9);

            border: 1px solid rgba(255,255,255,0.08);

            padding: 35px;

            border-radius: 25px;

            transition: 0.4s;

            backdrop-filter: blur(10px);

        }

        .folderCard:hover {

            transform: translateY(-10px);

            border-color: #6366f1;

            box-shadow:
            0 15px 40px rgba(99,102,241,0.25);

        }

        .folderCard h3 {

            font-size: 28px;

            font-weight: bold;

            margin-bottom: 18px;

        }

        .folderCard p {

            color: #cbd5e1;

            line-height: 1.8;

            font-size: 18px;

        }

        @keyframes float {

            0% {

                transform: translateY(0px);

            }

            50% {

                transform: translateY(-12px);

            }

            100% {

                transform: translateY(0px);

            }

        }

    </style>

    <script>

        function showInfo(type){

            const title =
            document.getElementById("title");

            const description =
            document.getElementById("description");

            if(type === "request"){

                title.innerHTML = "Request";

                description.innerHTML = `
User sends HTTP request to Laravel application.

Example:
GET /products
                `;
            }

            if(type === "route"){

                title.innerHTML = "Route";

                description.innerHTML = `
Routes decide which controller handles requests.

Example:

Route::get('/', function () {
    return view('home');
});
                `;
            }

            if(type === "controller"){

                title.innerHTML = "Controller";

                description.innerHTML = `
Controllers contain business logic.

Example:

ProductController@index()
                `;
            }

            if(type === "model"){

                title.innerHTML = "Model";

                description.innerHTML = `
Models communicate with database tables.

Example:

Product::all()
                `;
            }

            if(type === "database"){

                title.innerHTML = "Database";

                description.innerHTML = `
Laravel supports:

- MySQL
- PostgreSQL
- SQLite

All application data is stored here.
                `;
            }

            if(type === "view"){

                title.innerHTML = "View";

                description.innerHTML = `
Blade templates render frontend UI.

Example:

return view('home');
                `;
            }

        }

    </script>

</body>

</html>
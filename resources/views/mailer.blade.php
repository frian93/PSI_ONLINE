<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Simple Mailer</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow-sm border-0">

                    <div class="card-body p-4">

                        <h4 class="mb-4">
                            Send Email
                        </h4>

                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <form
                            method="POST"
                            action="{{ route('mailer.send') }}">

                            @csrf

                            <div class="mb-3">
                                <label class="form-label">
                                    To
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="recipient@example.com"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Subject
                                </label>

                                <input
                                    type="text"
                                    name="subject"
                                    class="form-control"
                                    placeholder="Test Email"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Message
                                </label>

                                <textarea
                                    name="message"
                                    class="form-control"
                                    rows="6"
                                    placeholder="Type your message..."
                                    required></textarea>
                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary w-100">
                                Send Email
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
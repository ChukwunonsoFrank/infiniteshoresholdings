<style>
    .guest-flow-page {
        min-height: 34rem;
        padding: 5rem 1.5rem;
        background: #f5f7f8;
    }

    .guest-flow-card {
        width: min(42rem, 100%);
        margin: 0 auto;
        padding: 3.5rem;
        background: #fff;
        border-top: .375rem solid #2654b8;
        box-shadow: 0 .5rem 2rem rgba(1, 31, 76, .12);
    }

    .guest-flow-card h1 {
        margin-bottom: 1rem;
        color: #011f4c;
    }

    .guest-flow-card > p {
        margin-bottom: 1.5rem;
        font-size: 1.125rem;
        line-height: 1.65;
    }

    .guest-flow-card label {
        display: block;
        margin: 1.25rem 0 .5rem;
        color: #303133;
        font-weight: 500;
    }

    .guest-flow-card input {
        display: block;
        width: 100%;
        height: 3.25rem;
        padding: 0 1.125rem;
        font-size: 1.0625rem;
        border: 2px solid #f3f3f3;
        background-color: #f3f3f3;
        border-radius: .3125rem;
        outline: 0;
        transition: .3s ease;
    }

    .guest-flow-card input:focus {
        border-color: #f69220;
    }

    .guest-flow-status {
        margin-bottom: 1.5rem;
        padding: 1rem;
        color: #155724;
        background: #dff2e3;
        border-left: .25rem solid #22863a;
    }

    .guest-flow-message {
        margin-bottom: 1.5rem;
        padding: 1rem;
        color: #7a2e0e;
        background: #fff1e6;
        border-left: .25rem solid #f69220;
    }

    .guest-flow-error {
        display: block;
        margin-top: .375rem;
        color: #b42318;
    }

    .guest-flow-card .guest-flow-code {
        max-width: 18rem;
        font-size: 1.375rem;
        font-weight: 600;
        letter-spacing: .35rem;
        text-align: center;
    }

    .guest-flow-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
        margin-top: 1.75rem;
    }

    .guest-flow-actions form {
        margin: 0;
    }

    @media (max-width: 640px) {
        .guest-flow-page {
            padding: 2.5rem 1rem;
        }

        .guest-flow-card {
            padding: 2rem 1.5rem;
        }

        .guest-flow-actions,
        .guest-flow-actions form,
        .guest-flow-actions button,
        .guest-flow-actions a {
            width: 100%;
            text-align: center;
        }
    }
</style>

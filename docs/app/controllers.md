# Controllers

The app controllers are located at `/app/Controllers`.

Bones controllers documentation can be found [here](https://github.com/bayfrontmedia/bones/blob/master/docs/usage/controllers.md).

- [Errors](#errors)

## Errors

The Errors controller exists for use by the exception handler when the app is not in debug mode.

| Method     | HTTP status | Event       | Filter          |
|------------|-------------|-------------|-----------------|
| `error404` | `404`       | `error.404` | `response.body` |

The exception data is passed as a parameter to the event, and the response body is passed through the filter.

For more information, see [Bones documentation](https://github.com/bayfrontmedia/bones/blob/master/docs/usage/exceptions.md#exception-handler).
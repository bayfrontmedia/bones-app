# Events: BootstrapEvents

Actions to perform in order to bootstrap the application.

| Subscription (method)                           | Event           | Priority |
|-------------------------------------------------|-----------------|----------|
| [modifyResponseHeaders](#modifyresponseheaders) | `app.bootstrap` | 10       |
| [sampleGreeting](#samplegreeting)               | `app.http`      | 10       |

## modifyResponseHeaders

Add the `X-Application` header to the [HTTP response](https://github.com/bayfrontmedia/bones/blob/master/docs/services/response.md).

## sampleGreeting

Return a sample response confirmation that Bones is successfully installed.
If handling HTTP requests, this would typically be removed in favor of using a router.

No response is sent when Bones is in maintenance mode.
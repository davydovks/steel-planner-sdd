import "@typespec/http";
import "../domain/production.tsp";
import "../common/errors.tsp";

using Http;

namespace SteelPlanner;

@doc("Учётные данные для входа")
model LoginRequest {
  email: string;
  password: string;
}

@doc("Токен доступа")
model AuthToken {
  token: string;
  token_type: string;
}

@route("/auth")
@tag("Auth")
interface Auth {
  @doc("Вход в систему")
  @route("/login")
  @post login(@body body: LoginRequest): AuthToken | ApiError;

  @doc("Выход из системы")
  @route("/logout")
  @useAuth(BearerAuth)
  @post logout(): void | ApiError;

  @doc("Текущий пользователь")
  @route("/me")
  @useAuth(BearerAuth)
  @get me(): User | ApiError;
}

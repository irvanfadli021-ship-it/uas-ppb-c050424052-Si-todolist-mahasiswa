import 'package:dio/dio.dart';
import '../../core/network/dio_client.dart';

class AuthService {
  final Dio _dio = DioClient().dio;

  Future<String> login(String email, String password) async {
    try {
      print(
          'AuthService.login: POST ${_dio.options.baseUrl}/api/login for $email');
      final resp = await _dio
          .post('/api/login', data: {'email': email, 'password': password});
      print('AuthService.login: response status=${resp.statusCode}');
      print('AuthService.login: response data=${resp.data}');
      if (resp.statusCode == 200) {
        final data = resp.data;
        final token = _extractToken(data);
        if (token == null || token.isEmpty) {
          print('AuthService.login: token not found in response');
          throw Exception(
              'Login response did not include a token: ${_shorten(resp.data)}');
        }
        return token;
      }
      throw Exception(
          'Login failed (status ${resp.statusCode}): ${_shorten(resp.data)}');
    } on DioException catch (e) {
      print(
          'AuthService.login DioError: status=${e.response?.statusCode} data=${e.response?.data} message=${e.message}');
      if (e.response != null && e.response?.data != null) {
        final body = e.response?.data;
        if (body is Map) {
          if (body['message'] != null)
            throw Exception(body['message'].toString());
          if (body['errors'] != null) {
            final errs = body['errors'];
            if (errs is Map && errs.values.isNotEmpty) {
              final first = errs.values.first;
              if (first is List && first.isNotEmpty)
                throw Exception(first.first.toString());
              throw Exception(first.toString());
            }
          }
        }
        throw Exception(_shorten(body));
      }
      throw Exception(e.message);
    }
  }

  String _shorten(Object? obj) {
    try {
      final s = obj?.toString() ?? '';
      return s.length > 200 ? s.substring(0, 200) + '...' : s;
    } catch (_) {
      return '';
    }
  }

  String? _extractToken(dynamic data) {
    if (data == null) return null;
    // direct map
    if (data is Map) {
      // common keys
      for (final k in ['token', 'access_token', 'accessToken', 'token_value']) {
        if (data.containsKey(k)) {
          final v = data[k];
          if (v is String && v.isNotEmpty) return v;
        }
      }
      // nested under 'data'
      if (data['data'] != null) {
        final nested = _extractToken(data['data']);
        if (nested != null && nested.isNotEmpty) return nested;
      }
      // search all nested maps
      for (final v in data.values) {
        final found = _extractToken(v);
        if (found != null && found.isNotEmpty) return found;
      }
    }
    // list -> search elements
    if (data is List) {
      for (final el in data) {
        final found = _extractToken(el);
        if (found != null && found.isNotEmpty) return found;
      }
    }
    // fallback: if it's a string that looks like a JWT
    if (data is String) {
      if (data.split('.').length >= 3) return data;
      return data.isNotEmpty ? data : null;
    }
    return null;
  }

  Future<void> register(Map<String, dynamic> payload) async {
    try {
      final resp = await _dio.post('/api/register', data: payload);
      if (resp.statusCode != 200 && resp.statusCode != 201) {
        throw Exception(
            'Register failed (status ${resp.statusCode}): ${_shorten(resp.data)}');
      }
    } on DioException catch (e) {
      print(
          'AuthService.register DioError: status=${e.response?.statusCode} data=${e.response?.data} message=${e.message}');
      if (e.response != null && e.response?.data != null) {
        final body = e.response?.data;
        if (body is Map) {
          if (body['message'] != null)
            throw Exception(body['message'].toString());
          if (body['errors'] != null) {
            final errs = body['errors'];
            if (errs is Map && errs.values.isNotEmpty) {
              final first = errs.values.first;
              if (first is List && first.isNotEmpty)
                throw Exception(first.first.toString());
              throw Exception(first.toString());
            }
          }
        }
        throw Exception(_shorten(body));
      }
      throw Exception(e.message);
    }
  }
}

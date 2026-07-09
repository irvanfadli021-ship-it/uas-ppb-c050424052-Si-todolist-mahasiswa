import 'package:dio/dio.dart';
import '../../core/network/dio_client.dart';

class ProfileService {
  final Dio _dio = DioClient().dio;

  Map<String, dynamic> extractUser(dynamic data) {
    if (data is Map) {
      final directUser = data['user'];
      if (directUser is Map) {
        return Map<String, dynamic>.from(directUser);
      }

      if (data.containsKey('id') || data.containsKey('name') || data.containsKey('email')) {
        return Map<String, dynamic>.from(data);
      }
    }

    return <String, dynamic>{};
  }

  Future<Map<String, dynamic>> fetchProfile() async {
    try {
      final resp = await _dio.get('/api/profile');
      if (resp.statusCode == 200) {
        final body = resp.data;
        if (body is Map) {
          return extractUser(body);
        }
      }
      throw Exception('Gagal memuat profil');
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  Future<Map<String, dynamic>> updateProfile(Map<String, dynamic> payload) async {
    try {
      final resp = await _dio.put('/api/profile', data: payload);
      if (resp.statusCode == 200) {
        final body = resp.data;
        if (body is Map) {
          return extractUser(body);
        }
      }
      throw Exception('Gagal memperbarui profil');
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  Future<void> updatePassword(Map<String, dynamic> payload) async {
    try {
      final resp = await _dio.put('/api/profile/password', data: payload);
      if (resp.statusCode != 200 && resp.statusCode != 201) {
        throw Exception('Gagal memperbarui password');
      }
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  Exception _handleError(DioException e) {
    final body = e.response?.data;
    if (body is Map) {
      if (body['message'] != null) {
        return Exception(body['message'].toString());
      }
      if (body['errors'] != null) {
        final errs = body['errors'];
        if (errs is Map && errs.values.isNotEmpty) {
          final first = errs.values.first;
          if (first is List && first.isNotEmpty) {
            return Exception(first.first.toString());
          }
          return Exception(first.toString());
        }
      }
    }
    return Exception(e.message ?? 'Permintaan profil gagal');
  }
}

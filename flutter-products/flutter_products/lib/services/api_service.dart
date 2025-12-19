import 'dart:convert';
import 'package:http/http.dart' as http;
import '../models/product.dart';

class ApiService {
  static const String baseUrl = "http://localhost:8080/api/products";

  static Future<List<Product>> getProducts() async {
    final res = await http.get(Uri.parse(baseUrl));
    if (res.statusCode == 200) {
      final List data = jsonDecode(res.body);
      return data.map((e) => Product.fromJson(e)).toList();
    }
    throw Exception("Failed to load products: ${res.body}");
  }

  static Future<void> createProduct({
    required String name,
    required int price,
    required String description,
  }) async {
    final res = await http.post(
      Uri.parse(baseUrl),
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
      },
      body: jsonEncode({
        "name": name,
        "price": price,
        "description": description,
      }),
    );

    if (res.statusCode != 201) {
      throw Exception("Failed to create product: ${res.body}");
    }
  }

  static Future<void> updateProduct({
    required int id,
    required String name,
    required int price,
    required String description,
  }) async {
    final res = await http.put(
      Uri.parse("$baseUrl/$id"),
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
      },
      body: jsonEncode({
        "name": name,
        "price": price,
        "description": description,
      }),
    );

    if (res.statusCode != 200) {
      throw Exception("Failed to update product: ${res.body}");
    }
  }

  static Future<void> deleteProduct(int id) async {
    final res = await http.delete(
      Uri.parse("$baseUrl/$id"),
      headers: {"Accept": "application/json"},
    );

    if (res.statusCode != 200) {
      throw Exception("Failed to delete product: ${res.body}");
    }
  }
}

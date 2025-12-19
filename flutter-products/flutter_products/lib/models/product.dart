class Product {
  final String id;
  final String name;
  final int price;
  final String description;

  Product({
    required this.id,
    required this.name,
    required this.price,
    required this.description,
  });

  factory Product.fromJson(Map<String, dynamic> json) {
    return Product(
      id: json['id'].toString(),
      name: (json['name'] ?? '').toString(),
      price: int.tryParse(json['price'].toString()) ?? 0,
      description: (json['description'] ?? '').toString(),
    );
  }
}

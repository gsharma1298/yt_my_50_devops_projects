output "environment" {
  value = var.environment
}

output "vpc_id" {
  value = module.vpc.vpc_id
}

output "subnet_ids" {
  value = module.vpc.public_subnet_ids
}

output "security_group_id" {
  value = module.vpc.security_group_id
}

output "ec2_instance_ids" {
  value = [for instance in module.ec2 : instance.instance_id]
}

output "ec2_public_ips" {
  value = [for instance in module.ec2 : instance.public_ip]
}
